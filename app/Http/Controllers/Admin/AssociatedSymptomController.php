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
 
        return view('admin.associated_symptom.view', compact('associatedSymptoms', 'symptoms'));
    }
 
    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'symptom_id' => 'required|exists:sub_categories,id',
            'associated_symptom' => 'required|string|max:255',
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
 
        if (!empty($request->associated_symptom_id)) {
            $assocObj = AssociatedSymptom::find($request->associated_symptom_id);
            $message = 'Associated Symptom updated successfully';
        } else {
            $assocObj = new AssociatedSymptom();
            $message = 'Associated Symptom saved successfully';
        }
 
        if (!$assocObj) {
            return response()->json(['success' => false, 'message' => 'Associated Symptom not found'], 404);
        }
 
        $assocObj->symptom_id = $request->symptom_id;
        $assocObj->associated_symptom = $request->associated_symptom;
 
        $assocObj->save();
 
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $assocObj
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
}
