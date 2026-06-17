<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssociatedSymptom;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Validator;
 
class AssociatedSymptomController extends Controller
{
    public function view(Request $request)
    {
        $search = $request->input('search');
        $query = AssociatedSymptom::with('symptom.category');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('associated_symptom', 'like', "%{$search}%");
            });
        }
        $associatedSymptoms = $query->paginate(20)->appends(['search' => $search]);
        $symptoms = SubCategory::with('category')->get();

        $existingAssociatedSymptoms = AssociatedSymptom::select('associated_symptom')
            ->distinct()
            ->pluck('associated_symptom');
 
        return view('admin.associated_symptom.view', compact('associatedSymptoms', 'symptoms', 'existingAssociatedSymptoms'));
    }
 
    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'symptom_id' => 'required',
            'associated_symptom' => 'required',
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

        $associatedInput = $request->associated_symptom;
        if (!is_array($associatedInput)) {
            $associatedInput = [$associatedInput];
        }

        $associatedSymptoms = array_filter(array_map('trim', $associatedInput));
        if (empty($associatedSymptoms)) {
            return response()->json([
                'success' => false,
                'errors' => ['associated_symptom' => ['The associated symptom field is required.']]
            ], 422);
        }
 
        if (!empty($request->associated_symptom_id)) {
            $assocObj = AssociatedSymptom::find($request->associated_symptom_id);
            if (!$assocObj) {
                return response()->json(['success' => false, 'message' => 'Associated Symptom not found'], 404);
            }

            // Update the original record with the first entry
            $assocObj->symptom_id = $symptomIds[0];
            $assocObj->associated_symptom = $associatedSymptoms[0];
            $assocObj->save();

            // Create remaining entries if they do not exist
            foreach ($symptomIds as $symptomId) {
                foreach ($associatedSymptoms as $val) {
                    if ($symptomId == $assocObj->symptom_id && $val == $assocObj->associated_symptom) {
                        continue;
                    }
                    AssociatedSymptom::firstOrCreate([
                        'symptom_id' => $symptomId,
                        'associated_symptom' => $val,
                    ]);
                }
            }

            $message = 'Associated Symptom updated successfully';
            $returnData = $assocObj;
        } else {
            // Create new entries
            $returnData = null;
            foreach ($symptomIds as $symptomId) {
                foreach ($associatedSymptoms as $val) {
                    $returnData = AssociatedSymptom::firstOrCreate([
                        'symptom_id' => $symptomId,
                        'associated_symptom' => $val,
                    ]);
                }
            }
            $message = 'Associated Symptoms saved successfully';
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
            return response()->json(['success' => false, 'message' => 'Associated Symptom ID is required'], 400);
        }
 
        $assocObj = AssociatedSymptom::find($request->id);
        if (!$assocObj) {
            return response()->json(['success' => false, 'message' => 'Associated Symptom not found'], 404);
        }
 
        $assocObj->delete();
 
        return response()->json([
            'success' => true,
            'message' => 'Associated Symptom deleted successfully'
        ]);
    }

    public function deleteAll(Request $request)
    {
        AssociatedSymptom::query()->delete();
        return response()->json([
            'success' => true,
            'message' => 'All Associated Symptoms deleted successfully'
        ]);
    }
}
