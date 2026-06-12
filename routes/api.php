<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\HomeController;
use App\Http\Controllers\API\HealthController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\FolderController;
use App\Http\Controllers\API\OilController;


Route::group(['prefix' => 'user'], function () {
    Route::post('/register', [AuthController::class, 'userRegister']);
    Route::post('/otp', [AuthController::class, 'VerifyOtp']);
    Route::post('/login', [AuthController::class, 'login']);


   Route::middleware('verify.jwt')->group(function () {

    //Home
    Route::get('/home', [HomeController::class, 'home']);
    Route::post('/update-vitals', [HomeController::class,'updateOrCreateVitals']);
    Route::post('/score', [HomeController::class, 'updateUserScore']);
    Route::get('/health-details', [HomeController::class, 'healthDetails']);

    //Profile
     Route::post('/profile-update', [ProfileController::class, 'profileSetup']);
     Route::get('/profile-view', [ProfileController::class, 'userProfile']);

     //user docs
     Route::post('/upload-doc', [ProfileController::class, 'uploadUserDoc']);
     Route::get('/view-docs', [ProfileController::class, 'getUserDocs']);
     Route::post('/delete-doc', [ProfileController::class, 'deleteUserDoc']);

     //disease
     Route::get('/symptoms', [HealthController::class, 'getSymptoms']);
     Route::post('/step1', [HealthController::class, 'step1']);
     Route::post('/step2', [HealthController::class, 'step2']);
     Route::get('/associated-symptoms', [HealthController::class, 'getAssociatedSymptoms']);
     Route::post('/diagnose-symptoms', [HealthController::class, 'diagnoseSymptoms']);
     Route::get('/assessments', [HealthController::class, 'getAssessments']);

     //oil
     Route::post('/update-oil', [OilController::class, 'updateOrCreateOil']);
     Route::post('/update-realtime-oil', [OilController::class, 'updateRealtimeOil']);
     Route::get('/get-oil', [OilController::class, 'getOilUsage']);
     Route::post('/get-oil', [OilController::class, 'updateConsumptionOil']);
     Route::post('/update-consumption-oil', [OilController::class, 'updateConsumptionOil']);

    //folder
     Route::post('/create-folder',[FolderController::class,'createFolder']);        Route::get('/get-folders',[FolderController::class,'getFolders']);
     Route::post('/create-data',[FolderController::class,'createData']);      Route::post('/get-folder-data',[FolderController::class,'getFolderData']);

     //passcode
     Route::post('/set-passcode', [HomeController::class, 'setPasscode']);
     Route::post('/verify-passcode', [HomeController::class, 'verifyPasscode']);

     Route::post('/logout', [AuthController::class, 'logout']);





      });
    });




