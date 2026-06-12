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
            'symptom_id' => 'required|exists:sub_categories,id',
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
 
        if (!empty($request->diagnosis_id)) {
            $diagnosisObj = Diagnosis::find($request->diagnosis_id);
            $message = 'Diagnosis updated successfully';
        } else {
            $diagnosisObj = new Diagnosis();
            $message = 'Diagnosis saved successfully';
        }
 
        if (!$diagnosisObj) {
            return response()->json(['success' => false, 'message' => 'Diagnosis not found'], 404);
        }
 
        $diagnosisObj->symptom_id = $request->symptom_id;
        $diagnosisObj->diagnosis = $request->diagnosis;
        $diagnosisObj->associated_symptoms = $request->associated_symptoms ?? [];
        $diagnosisObj->progression = $request->progression;
        $diagnosisObj->severity = $request->severity;
        $diagnosisObj->age = $request->age;
        $diagnosisObj->gender = $request->gender;
        $diagnosisObj->risk_factors = $request->risk_factors;
 
        $diagnosisObj->save();
 
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $diagnosisObj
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
}
