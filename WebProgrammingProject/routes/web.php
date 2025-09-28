<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MenuitemsController;
use App\Http\Controllers\CredentialsController;
use App\Http\Middleware\StatusRestriction;
use App\Http\Controllers\OutletsController;
use App\Http\Controllers\BookingsController;
use App\Http\Middleware\MemberRestriction;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/home',[MenuitemsController::class,'favoriteitems']);
Route::get('/Login',function(){
    return view('LoginPage');
});
Route::get('/Register',function(){
    return view('RegistrationPage');
});
Route::post('/Login',[LoginController::class,'loginvalidator']
);
Route::get('/outlets',[OutletsController::class,'outletview']);
Route::post('/outlets',[OutletsController::class,'search']);
Route::post('/Register',[LoginController::class,'registrationvalidator']);



Route::middleware([MemberRestriction::class.':2'])->group(function(){
    Route::get('/createoutlet',[OutletsController::class,'outletadminview']);
    Route::get('/createmenu',[MenuitemsController::class,'addmenusview']);
    Route::post('/createoutlet',[OutletsController::class,'addoutlet'])->middleware('web');
    Route::post('/editoutlet',[OutletsController::class,'editoutlet']);
    Route::get('/editoutlet/{i}',[OutletsController::class,'vieweditoutlet']);
    Route::post('/addmenu',[MenuitemsController::class,'addmenu']);
    Route::get('/editmenu/{i}',[MenuitemsController::class,'editmenuview']);
    Route::post('/editmenu',[MenuitemsController::class,'editmenu']);
});
Route::middleware([MemberRestriction::class.':1?2'])->group(function(){
    Route::get('/bookings',[BookingsController::class,'viewbookings']);
    Route::get('/profile',
[LoginController::class,'profileproducer']);
Route::get('/logout',[LoginController::class,'logout']);
    
});
Route::middleware([MemberRestriction::class.':1'])->group(function(){
    Route::post('/addbooking',[BookingsController::class,'makebooking']);
});


Route::get('/menu',[MenuitemsController::class,'guestmenu']);
Route::post('/menu',[MenuitemsController::class,'search']);
