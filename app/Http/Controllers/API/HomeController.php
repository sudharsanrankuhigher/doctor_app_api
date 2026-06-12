<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\UserDetails;
use App\Services\VitalAnalyzer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(Request $request)
{
    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'status' => 401,
            'message' => 'Unauthorized',
        ], 401);
    }

    $vital = UserDetails::where('user_id', $user->id)->first();

    $vitalStatus = VitalAnalyzer::analyze($vital);

    return response()->json([
        'status' => 200,
        'message' => 'Successfully fetch home',
        'data' => [
            'Check_helth_score' => round($user->score ?? 0),
            'Check_symptoms_score' => $user->symptoms_count ?? 0,

            'Your_vital' => [
                'Heart_rate' => $vital->heart_rate ?? null,

                'Blood_pressure' => [
                    'Sys' => $vital->sys ?? null,
                    'Dia' => $vital->dia ?? null,
                ],

                'Respiratory_rate' => $vital->respiratory_rate ?? null,
                'spO2' => $vital->spo2 ?? null,
                'sugar' => $vital->sugar ?? null,

                'updated_date' => $vital && $vital->updated_at
                ? $vital->updated_at->toDateTimeString()
                : null,

              'vital_details' => $vitalStatus['details'] ?? [],
              'overall_status' => $vitalStatus['status'],
              'overall_message' => $vitalStatus['message'],

            ],
        ]
    ]);
}

   public function updateOrCreateVitals(Request $request)
{

    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'status' => 401,
            'message' => 'Unauthorized',
        ], 401);
    }

    $validator = Validator::make($request->all(), [
        'heart_rate' => 'nullable|integer',
        'sys' => 'nullable|integer',
        'dia' => 'nullable|integer',
        'respiratory_rate' => 'nullable|integer',
        'spo2' => 'nullable|integer',
        'sugar' => 'nullable|integer',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 409,
            'message' => $validator->errors()->first(),
        ], 409);
    }

    $vital = UserDetails::where('user_id', $user->id)->first();

    if (!$vital) {
        $vital = new UserDetails();
        $vital->user_id = $user->id;
    }

    if ($request->has('heart_rate')) {
        $vital->heart_rate = $request->heart_rate;
    }

    if ($request->has('sys')) {
        $vital->sys = $request->sys;
    }

    if ($request->has('dia')) {
        $vital->dia = $request->dia;
    }

    if ($request->has('respiratory_rate')) {
        $vital->respiratory_rate = $request->respiratory_rate;
    }

    if ($request->has('spo2')) {
        $vital->spo2 = $request->spo2;
    }

    if ($request->has('sugar')) {
        $vital->sugar = $request->sugar;
    }

    $vital->save();

    return response()->json([
        'status' => 200,
        'message' => 'Successfully updated vitals',
    ]);
}

public function updateUserScore(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'status' => 401,
            'message' => 'Unauthorized',
        ], 401);
    }

    $validator = Validator::make($request->all(), [
        'score' => 'required|numeric|min:0',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 409,
            'message' => $validator->errors()->first(),
        ], 409);
    }

    $user->score = $request->score;
    $user->save();

    return response()->json([
        'status' => 200,
        'message' => 'Score successfully updated',
    ]);
}

public function healthDetails(Request $request)
{
    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'status' => 401,
            'message' => 'Unauthorized',
        ], 401);
    }

    $healthScore = round($user->score ?? 0);

    $symptomsCount = $user->symptoms_count ?? 0;

    return response()->json([
        'status' => 200,
        'message' => 'Successfully fetch health details',
        'data' => [
            'health_score' => $healthScore,
            'symptoms_count' => $symptomsCount,
        ]
    ]);
}

public function setPasscode(Request $request)
    {
         /** @var \App\Models\User $user */
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'passcode' => 'required|digits:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }
        $user->passcode = Hash::make($request->passcode);
        $user->save();

        return response()->json([
            'status' => 200,
            'message' => 'Passcode set successfully',
        ]);
    }


    // 🔹 VERIFY PASSCODE
    public function verifyPasscode(Request $request)
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'passcode' => 'required|digits:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        if ($user->passcode && Hash::check($request->passcode, $user->passcode)) {
            return response()->json([
                'status' => 200,
                'message' => 'Passcode correct',
                'passcode' => true,
            ]);
        }

        return response()->json([
            'status' => 400,
            'message' => 'Invalid passcode',
            'passcode' => false,
        ], 400);
    }
}
