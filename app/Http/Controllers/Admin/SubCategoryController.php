<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class SubCategoryController extends Controller
{
    public function view(Request $request){
        $search = $request->input('search');
        $query = SubCategory::with('category');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        $subcategories = $query->paginate(10)->appends(['search' => $search]);
        $categories = Category::all();

        return view('admin.subcategory.view', compact('subcategories', 'categories'));
    }

    public function save(Request $request){

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (!empty($request['subcategory_id'])) {
            $subcategory = SubCategory::find($request['subcategory_id']);
            $message = 'SubCategory Updated successfully';
        } else {
            $subcategory = new SubCategory();
            $message = 'SubCategory saved successfully';
        }

        $subcategory->name = $request->name;
        $subcategory->category_id = $request->category_id;
        $subcategory->save();

        return response()->json([
            'success' => true,
            'message' => $message,
            'subcategory' => $subcategory
        ]);
    }

    public function destroy(Request $request)
    {
        if (!$request->id) {
            return response()->json(['success' => false, 'message' => 'SubCategory ID is required'], 400);
        }

        $subcategory = SubCategory::find($request->id);

        if (!$subcategory) {
            return response()->json(['success' => false, 'message' => 'SubCategory not found'], 404);
        }

        $subcategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'SubCategory deleted successfully'
        ]);
    }
}
