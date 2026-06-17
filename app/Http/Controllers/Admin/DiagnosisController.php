<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Diagnosis;
use App\Models\SubCategory;
use App\Models\AssociatedSymptom;
use Illuminate\Support\Facades\Validator;
 
class DiagnosisController extends Controller
{
    public function view(Request $request)
    {
        $search = $request->input('search');
        $query = Diagnosis::with('symptom.category');

        if ($search) {
            $assocSymptomIds = AssociatedSymptom::where('associated_symptom', 'like', "%{$search}%")
                ->pluck('id')
                ->toArray();

            $query->where(function($q) use ($search, $assocSymptomIds) {
                $q->where('id', $search)
                  ->orWhere('diagnosis', 'like', "%{$search}%")
                  ->orWhereHas('symptom', function($subQuery) use ($search) {
                      $subQuery->where('name', 'like', "%{$search}%");
                  });

                if (!empty($assocSymptomIds)) {
                    $q->orWhere(function($subQ) use ($assocSymptomIds) {
                        foreach ($assocSymptomIds as $id) {
                            $subQ->orWhereJsonContains('associated_symptoms', (string)$id)
                                 ->orWhereJsonContains('associated_symptoms', (int)$id);
                        }
                    });
                }
            });
        }

        $diagnoses = $query->paginate(20)->appends(['search' => $search]);
        $symptoms = SubCategory::with('category')->get();
        $associatedSymptomsGrouped = AssociatedSymptom::all()->groupBy('symptom_id');
 
        return view('admin.diagnosis.view', compact('diagnoses', 'symptoms', 'associatedSymptomsGrouped'));
    }
 
    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'symptom_id' => 'required',
            'diagnosis' => 'required|string|max:255',
            'associated_symptoms' => 'nullable|array',
            'associated_symptoms.*' => 'exists:associated_symptoms,id',
            'progression' => 'nullable|string|max:255',
            'severity' => 'nullable|string|max:255',
            'age' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'risk_factors' => 'nullable|string',
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $symptomIds = $request->symptom_id;
        if (!is_array($symptomIds)) {
            $symptomIds = [$symptomIds];
        }
 
        if (!empty($request->diagnosis_id)) {
            $diagnosisObj = Diagnosis::find($request->diagnosis_id);
            if (!$diagnosisObj) {
                return response()->json(['success' => false, 'message' => 'Diagnosis not found'], 404);
            }

            // Update the original record with the first entry
            $diagnosisObj->symptom_id = $symptomIds[0];
            $diagnosisObj->diagnosis = $request->diagnosis;
            $diagnosisObj->associated_symptoms = $request->associated_symptoms ?? [];
            $diagnosisObj->progression = $request->progression;
            $diagnosisObj->severity = $request->severity;
            $diagnosisObj->age = $request->age;
            $diagnosisObj->gender = $request->gender;
            $diagnosisObj->risk_factors = $request->risk_factors;
            $diagnosisObj->save();

            // Create remaining entries if more than one symptom_id is selected
            for ($i = 1; $i < count($symptomIds); $i++) {
                Diagnosis::create([
                    'symptom_id' => $symptomIds[$i],
                    'diagnosis' => $request->diagnosis,
                    'associated_symptoms' => $request->associated_symptoms ?? [],
                    'progression' => $request->progression,
                    'severity' => $request->severity,
                    'age' => $request->age,
                    'gender' => $request->gender,
                    'risk_factors' => $request->risk_factors,
                ]);
            }

            $message = 'Diagnosis updated successfully';
            $returnData = $diagnosisObj;
        } else {
            // Create new entries
            $returnData = null;
            foreach ($symptomIds as $symptomId) {
                $returnData = Diagnosis::create([
                    'symptom_id' => $symptomId,
                    'diagnosis' => $request->diagnosis,
                    'associated_symptoms' => $request->associated_symptoms ?? [],
                    'progression' => $request->progression,
                    'severity' => $request->severity,
                    'age' => $request->age,
                    'gender' => $request->gender,
                    'risk_factors' => $request->risk_factors,
                ]);
            }
            $message = 'Diagnoses saved successfully';
        }
 
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $returnData
        ]);
    }
 
    public function destroy(Request $request)
    {
        if (!$request->id) {
            return response()->json(['success' => false, 'message' => 'Diagnosis ID is required'], 400);
        }
 
        $diagnosisObj = Diagnosis::find($request->id);
        if (!$diagnosisObj) {
            return response()->json(['success' => false, 'message' => 'Diagnosis not found'], 404);
        }
 
        $diagnosisObj->delete();
 
        return response()->json([
            'success' => true,
            'message' => 'Diagnosis deleted successfully'
        ]);
    }

    public function deleteAll(Request $request)
    {
        Diagnosis::query()->delete();
        return response()->json([
            'success' => true,
            'message' => 'All Diagnoses deleted successfully'
        ]);
    }
}
