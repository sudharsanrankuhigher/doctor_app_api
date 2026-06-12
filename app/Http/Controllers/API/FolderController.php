<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Models\FolderData;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FolderController extends Controller
{

    public function createFolder(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'folder_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        $folder = new Folder();
        $folder->user_id = $user->id;
        $folder->folder_name = $request->folder_name;
        $folder->save();

        return response()->json([
            'status' => 200,
            'message' => 'Folder created successfully',
        ]);
    }


    public function getFolders(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $folders = Folder::where('user_id',$user->id)->get();

        return response()->json([
            'status' => 200,
            'message' => 'Folder fetch successfully',
            'data' => $folders
        ]);
    }

    public function createData(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'folder_id' => 'required|integer',
            'value' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        $data = new FolderData();
        $data->folder_id = $request->folder_id;
        $data->value = $request->value;
        $data->save();

        return response()->json([
            'status' => 200,
            'message' => 'Data added successfully',
        ]);
    }


    public function getFolderData(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'folder_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        $data = FolderData::where('folder_id',$request->folder_id)->get();

        return response()->json([
            'status' => 200,
            'message' => 'get Folder data fetch successfully',
            'data' => $data
        ]);
    }

}
