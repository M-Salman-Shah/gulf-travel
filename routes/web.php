<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartnerController;

Route::get('/',[HomeController::class,'index'])->name("home");

Route::get('/partner',[PartnerController::class,'index'])->name("partner");
Route::get('/partner/create',[PartnerController::class,'create']);
Route::post('/partner/store', [PartnerController::class,'store']);
Route::get('/partner/listing', [PartnerController::class,'listing'])->name("partnerListing");
Route::get('/partner/{id}/edit',[PartnerController::class,'edit']);
Route::put('partner/{id}/update',[PartnerController::class,'update']);
Route::delete('/partner/{id}/delete', [PartnerController::class,'destroy']);


Route::get('/company',[CompanyController::class,'index'])->name('company');
Route::get('/company/listing',[CompanyController::class,'companyListing'])->name('companyListing');
Route::get('/company/{id}/edit',[CompanyController::class,'edit']);
Route::put('/company/{id}/update',[CompanyController::class,'update']);
Route::delete('/company/{id}/delete', [CompanyController::class,'destroy']);


Route::get('/dropdown',[CompanyController::class,'dropDown']);


Route::get('/client',[ClientController::class,'index'])->name("clients");
Route::get('/client/listing',[ClientController::class,'clientListing'])->name('clientListing');
Route::get('/client/{id}/details',[ClientController::class,'details'])->name("clientDetails");
Route::get('/client/{id}/edit',[ClientController::class,'edit']);
Route::post('/client/{id}/update',[ClientController::class,'update']);
Route::delete('/client/{id}/delete', [ClientController::class,'destroy']);

Route::get('/registration',[RegistrationController::class,'index']);
Route::get('/registration/create',[RegistrationController::class,'create']);
Route::post('/registration/store',[RegistrationController::class,'store']);
