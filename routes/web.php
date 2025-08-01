<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\AuthController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\PermissionController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\EmailOtpController;



// Login Routes
Route::get('/',function(){
    return view('welcome');
});
// Route::get('/login',[AuthController::class,'login'])->name('login');
// Route::post('login',[AuthController::class,'loginCheck'])->name('loginCheck');
// Route::get('logout',[Authcontroller::class,'logout'])->name('logout');

Route::group(['prefix' => 'dashboard'], function () {
    Route::middleware(['auth'])->group(function(){
        Route::get('/',[AuthController::class,'dashboard'])->name('dashboard');
        Route::get('/register',[AuthController::class,'register'])->name('register');
        Route::post('/register-save',[AuthController::class,'registerSave'])->name('registerSave');

        Route::resource('products', ProductController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('profiles', ProfileController::class);

       
        Route::resource('users', UserController::class);
        Route::post('update-profile',[UserController::class,'updateProfile'])->name('updateProfile');
        Route::post('update-two-factor', [UserController::class, 'updateTwoFactor'])->name('updateTwoFactor');
        
       
    });
});

// Route::resource('users', UserController::class);
// Route::post('update-profile',[UserController::class,'updateProfile'])->name('updateProfile');
// Route::post('update-two-factor', [UserController::class, 'updateTwoFactor'])->name('updateTwoFactor');

// Route::resource('products', ProductController::class);
// Route::resource('roles', RoleController::class);
// Route::resource('permissions', PermissionController::class);
// Route::resource('profiles', ProfileController::class);

Route::get('login',[EmailOtpController::class,'index'])->name('login');
Route::post('auth',[EmailOtpController::class,'store'])->name('auth');
Route::get('verify-otp',[EmailOtpController::class,'verifyOtp'])->name('verify.otp');
Route::post('otp-match',[EmailOtpController::class,'otpMatch'])->name('otpMatch');
Route::get('logout',[EmailOtpController::class,'logout'])->name('logout');

