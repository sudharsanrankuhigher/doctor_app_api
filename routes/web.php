<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Authenticate;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DiseaseController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\DiagnosisController;
use App\Http\Controllers\Admin\AssociatedSymptomController;

Route::get('/', function () {
    return view('auth.login');
});


Route::prefix('admin')->group(function () {
 
   Route::middleware(['guest'])->as('admin.')->group(function () {

        Route::view('/login', 'auth.login')->name('login');
        Route::view('/register', 'auth.register')->name('register');

        Route::controller(Authenticate::class)->group(function () {
            Route::post('/authenticate', 'adminAuthenticate')->name('authenticate');
            Route::post('/register/update', 'registerUpdate')->name('register.update');
        });
    });

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        //category
          Route::prefix('category')->controller(CategoryController::class)->group(function () {
            Route::get('/list', 'view')->name('view.category');
            Route::post('/save', 'save')->name('save.category');
            Route::post('/delete', 'destroy')->name('delete.category');
            Route::post('/delete-bulk', 'destroyBulk')->name('deleteBulk.category');
        });

        //subcategory
        Route::prefix('subcategory')->controller(SubCategoryController::class)->group(function () {
            Route::get('/list', 'view')->name('view.subcategory');
            Route::post('/save', 'save')->name('save.subcategory');
            Route::post('/delete', 'destroy')->name('delete.subcategory');
        });


        //disease
        Route::prefix('disease')->controller(DiseaseController::class)->group(function () {
            Route::get('/list', 'view')->name('view.disease');
            Route::post('/save', 'save')->name('save.disease');
            Route::post('/delete', 'destroy')->name('delete.disease');
            Route::post('/import', 'import')->name('import.disease');
        });

        //diagnosis
        Route::prefix('diagnosis')->controller(DiagnosisController::class)->group(function () {
            Route::get('/list', 'view')->name('view.diagnosis');
            Route::post('/save', 'save')->name('save.diagnosis');
            Route::post('/delete', 'destroy')->name('delete.diagnosis');
            Route::post('/delete-all', 'deleteAll')->name('deleteAll.diagnosis');
        });

        //associated symptoms
        Route::prefix('associated-symptom')->controller(AssociatedSymptomController::class)->group(function () {
            Route::get('/list', 'view')->name('view.associated_symptom');
            Route::post('/save', 'save')->name('save.associated_symptom');
            Route::post('/delete', 'destroy')->name('delete.associated_symptom');
            Route::post('/delete-all', 'deleteAll')->name('deleteAll.associated_symptom');
        });

        //user list
        Route::get('/users/list', [UserController::class, 'view'])->name('view.users');


         Route::post('/user_logout', [Authenticate::class, 'user_logout'])->name('admin.user_logout');

   });
});
