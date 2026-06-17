<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function view(Request $request){
        $search = $request->input('search');
        $query = Category::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        $categories = $query->paginate(10)->appends(['search' => $search]);
        return view('admin.category.view', compact('categories'));
    }

     public function save(Request $request){

        $validator = Validator::make($request->all(), [
            'category_name' => 'required|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (!empty($request['category_id'])) {
            $category = Category::find($request['category_id']);
            $message = 'Category Updated successfully';
        } else {
            $category = new Category();
            $message = 'Category saved successfully';
        }

        $category->name = $request->category_name;
        $category->save();

        return response()->json([
            'success' => true,
            'message' => $message,
            'category' => $category
        ]);
    }

    public function destroy(Request $request)
    {
        if (!$request->id) {
            return response()->json(['success' => false, 'message' => 'Category ID is required'], 400);
        }

        $category = Category::find($request->id);
        if (!$category) {
            return response()->json(['success' => false, 'message' => 'Category not found'], 404);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }

    public function destroyBulk(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids) || !is_array($ids)) {
            return response()->json(['success' => false, 'message' => 'No Organ IDs provided'], 400);
        }

        Category::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Selected Organs deleted successfully'
        ]);
    }
}
