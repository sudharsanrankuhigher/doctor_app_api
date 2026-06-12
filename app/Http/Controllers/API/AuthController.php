<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   public function userRegister(Request $request) {

    $validator = Validator::make($request->all(), [
        'first_name' => 'required',
        'last_name'  => 'required',
        'mobile_no'  => ['required', 'digits:10'],
        'email_id'   => ['required', 'email'],
        'password'   => ['required', 'min:6']
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status'  => 409,
            'message' => $validator->errors()->first(),
        ], 409);
    }

    $mobile_number = $request->mobile_no;
    $isResend = $request->boolean('resend_otp');

    if (!$isResend) {
        $user = User::where('mobile_no', $mobile_number)->first();
        if ($user) {
            return response()->json([
                'status'  => 404,
                'message' => 'Mobile Number Already Registered.',
            ], 404);
        }
    } else {
        if (!Cache::has('mobile_' . $mobile_number)) {
            return response()->json([
                'status' => 404,
                'message' => 'Session expired. Please register again.',
            ], 404);
        }
    }

    $otp = "0000";

    Cache::putMany([
        'otp_' . $mobile_number    => $otp,
        'mobile_' . $mobile_number => $mobile_number,
        'first_' . $mobile_number  => $request->first_name,
        'last_' . $mobile_number   => $request->last_name,
        'email_' . $mobile_number  => $request->email_id,
        'pass_' . $mobile_number   => Hash::make($request->password),
    ], 300);

    return response()->json([
        'status'  => 200,
        'message' => $isResend
                        ? 'OTP resent successfully'
                        : 'Successfully added and send otp',
        'otp' => $otp
    ]);
}


    // VERIFY OTP
    public function verifyOtp(Request $request) {
        $validator = Validator::make($request->all(), [
            'mobile_no' => 'required|digits:10',
            'otp'       => 'required|digits:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        $mobile_number = $request['mobile_no'];
        $stored_otp    = Cache::get('otp_' . $mobile_number);
        $stored_mobile = Cache::get('mobile_' . $mobile_number);

        if (!$stored_mobile) {
    return response()->json([
        'status' => 404,
        'message' => 'Invalid mobile number.',
    ], 404);
}

      if (!$stored_otp || !$stored_mobile) {
        return response()->json([
            'status' => 404,
            'message' => 'OTP expired. Please resend OTP.',
        ], 404);
    }

    if ((string)$stored_otp !== (string)$request->otp) {
        return response()->json([
            'status' => 404,
            'message' => 'Invalid OTP.',
        ], 404);
    }

        $user = User::where('mobile_no', $mobile_number)->first();

        if (empty($user)) {
            $user = new User();
            $user->first_name = Cache::get('first_' . $mobile_number);
            $user->last_name  = Cache::get('last_' . $mobile_number);
            $user->email      = Cache::get('email_' . $mobile_number);
            $user->mobile_no  = $mobile_number;
            $user->password   = Cache::get('pass_' . $mobile_number);
            $user->save();
        }

        Cache::forget('otp_' . $mobile_number);
        Cache::forget('mobile_' . $mobile_number);
        Cache::forget('first_' . $mobile_number);
        Cache::forget('last_' . $mobile_number);
        Cache::forget('email_' . $mobile_number);
        Cache::forget('pass_' . $mobile_number);

        return response()->json([
            'status'  => 200,
            'message' => 'Successfully create account',
        ], 200);
    }

    // LOGIN (email OR mobile + password)
    public function login(Request $request) {
        $validator = Validator::make($request->all(), [
            'user_id'  => ['required'],
            'password' => ['required']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 409,
                'message' => $validator->errors()->first(),
            ], 409);
        }

        $user = User::where('email', $request->user_id)
            ->orWhere('mobile_no', $request->user_id)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 401,
                'message' => 'Invalid Credentials',
            ], 401);
        }

         $profileExists = $user->profile()->exists();
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'status'  => 200,
            'message' => 'Login successfully',
            'token'   => $token,
            'profile_exists'  => $profileExists // true / false
        ]);
    }

    public function logout(Request $request) {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json([
                'status' => 200,
                'message' => 'Logged out successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong: '.$e->getMessage()
            ]);
        }
    }
}
