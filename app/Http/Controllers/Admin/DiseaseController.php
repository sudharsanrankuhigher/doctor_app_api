<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Disease;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DiseaseImport;
use App\Models\Category;

class DiseaseController extends Controller
{
    public function view(){
        $diseases = Disease::with('category')->paginate(20);
        $categories = Category::all();
        return view('admin.disease.view', compact('diseases','categories'));
    }

    public function save(Request $request){
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'disease_name' => 'required|string|max:255',
            'secondary_symptom' => 'required|string|max:255',
            'tertiary_symptom' => 'required|string|max:255',
            'duration' => 'required|string|max:100',
            'progression' => 'required|string|max:100',
            'intensity' => 'required|string|max:50',
            'alcohol_use' => 'required|in:yes,no',
            'smoking' => 'required|in:yes,no',
            'hypertens' => 'required|in:yes,no',
            'diabetes' => 'required|in:yes,no',
            'diet_type' => 'required|string|max:100',
            'probability' => 'required|numeric|min:0|max:100',
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (!empty($request->id)) {
            $disease = Disease::find($request->id);
            $message = 'Disease updated successfully';
        } else {
            $disease = new Disease();
            $message = 'Disease saved successfully';
        }

        $disease->category_id = $request->category_id;
        $disease->disease_name = $request->disease_name;
        $disease->secondary_symptom = $request->secondary_symptom;
        $disease->tertiary_symptom = $request->tertiary_symptom;
        $disease->duration = $request->duration;
        $disease->progression = $request->progression;
        $disease->intensity = $request->intensity;
        $disease->alcohol_use = $request->alcohol_use;
        $disease->smoking = $request->smoking;
        $disease->hypertens = $request->hypertens;
        $disease->diabetes = $request->diabetes;
        $disease->diet_type = $request->diet_type;
        $disease->probability = $request->probability;
        $disease->reason = $request->reason;

        $disease->save();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $disease
        ]);
    }

    public function destroy(Request $request)
    {
        $disease = Disease::find($request->id);
        if (!$disease) {
            return response()->json(['success'=>false,'message'=>'Not found']);
        }
        $disease->delete();
        return response()->json(['success'=>true,'message'=>'Deleted successfully']);
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,csv'
    ]);

    try {
        Excel::import(new DiseaseImport, $request->file('file'));

        return response()->json([
            'success' => true,
            'message' => 'Diseases imported successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}

}
