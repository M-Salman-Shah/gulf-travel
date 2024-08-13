<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RollController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\TravelAgencyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get("/login" , [LoginController::class,'index'])->name('login');
Route::post("/login" , [LoginController::class,'check'])->name('login');
Route::get("/logout",[LoginController::class,'logout'])->name('logout');

Route::post('/check-email', [PartnerController::class, 'checkEmail']);




Route::middleware('guest')->group(function () {
//    Route::get('register', [RegisteredUserController::class, 'create'])
//        ->name('register');
//
//    Route::post('register', [RegisteredUserController::class, 'store']);
//
//   Route::get('login', [AuthenticatedSessionController::class, 'create'])
//                ->name('login');
//
//    Route::post('login', [AuthenticatedSessionController::class, 'store']);
//
//    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
//        ->name('password.request');
//
//    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
//        ->name('password.email');
//
//    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
//        ->name('password.reset');
//
//    Route::post('reset-password', [NewPasswordController::class, 'store'])
//        ->name('password.store');


});

//Route::middleware('auth')->group(function () {

//    Route::get('verify-email', EmailVerificationPromptController::class)
//        ->name('verification.notice');
//
//    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
//        ->middleware(['signed', 'throttle:6,1'])
//        ->name('verification.verify');
//
//    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
//        ->middleware('throttle:6,1')
//        ->name('verification.send');
//
//    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
//        ->name('password.confirm');
//
//    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
//
//    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
//
//    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
//        ->name('logout');



    Route::get('/payment',[PaymentController::class,'index'])->name("payments");
    Route::get('/payment/listing',[PaymentController::class,'listing'])->name("paymentListing");
    Route::get('/payment/{id}/edit',[PaymentController::class,'edit']);
    Route::post('/payment/{id}/update',[PaymentController::class,'update']);
    Route::delete('/payment/{id}/delete', [PaymentController::class,'destroy']);

    Route::get('/permission',[PermissionController::class,'index'])->name("permission");
    Route::get('/permission/listing',[PermissionController::class,'permissionListing'])->name('permissionListing');
    Route::get('/permission/{id}/details',[PermissionController::class,'details'])->name("permissionDetails");
    Route::get('/permission/{id}/edit',[PermissionController::class,'edit']);
    Route::post('/permission/{id}/update',[PermissionController::class,'update']);
    Route::delete('/permission/{id}/delete', [PermissionController::class,'destroy']);

    Route::get('/roll',[RollController::class,'index'])->name("roll");
    Route::get('/roll/listing',[RollController::class,'listing'])->name('rollListing');
    Route::get('/roll/{id}/details',[RollController::class,'details'])->name("rollDetails");
    Route::get('/roll/{id}/edit',[RollController::class,'edit']);
    Route::post('/roll/{id}/update',[RollController::class,'update']);
    Route::delete('/roll/{id}/delete', [RollController::class,'destroy']);


    Route::get("/invoice",[InvoiceController::class, 'index'])->name("invoices");
    Route::get("/invoice/{client_id}/create-invoice",[InvoiceController::class, 'create'])->name("createInvoice");
    Route::get("/invoice/{id}/delete",[InvoiceController::class, 'delete']);
    Route::get("/invoice/{id}/edit",[InvoiceController::class, 'edit']);
    Route::post("/invoice/{client_id}/create-invoice",[InvoiceController::class, 'store'])->name("storeInvoice");
    Route::get("/invoice/{invoice_id}/preview",[InvoiceController::class, 'preview'])->name("previewInvoice");
    Route::get("/invoice/{invoice_id}/download",[InvoiceController::class, 'download'])->name("downloadInvoice");


    Route::get('/',[HomeController::class,'index'])->name("home");

    Route::get('/partner',[PartnerController::class,'index'])->name("partner");
    Route::get('/partner/create',[PartnerController::class,'create']);
    Route::post('/partner/store', [PartnerController::class,'store']);
    Route::get('/partner/listing', [PartnerController::class,'listing'])->name("partnerListing");
    Route::get('/partner/{id}/edit',[PartnerController::class,'edit']);
    Route::put('partner/{id}/update',[PartnerController::class,'update']);
    Route::delete('/partner/{id}/delete', [PartnerController::class,'destroy']);

    Route::get('/travel-agency',[TravelAgencyController::class,'index'])->name("travel-agency");
    Route::get('/travel-agency/create',[TravelAgencyController::class,'create']);
    Route::post('/travel-agency/store', [TravelAgencyController::class,'store']);
    Route::get('/travel-agency/listing', [TravelAgencyController::class,'listing'])->name("travelAgencyListing");
    Route::get('/travel-agency/{id}/edit',[TravelAgencyController::class,'edit']);
    Route::put('/travel-agency/{id}/update',[TravelAgencyController::class,'update']);
    Route::delete('/travel-agency/{id}/delete', [TravelAgencyController::class,'destroy']);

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

    Route::get('/user',[UserController::class,'index'])->name("users");
    Route::get('/user/listing',[UserController::class,'userListing'])->name('userListing');
    Route::get('/user/{id}/details',[UserController::class,'details'])->name("userDetails");
    Route::get('/user/{id}/edit',[UserController::class,'edit']);
    Route::post('/user/{id}/update',[UserController::class,'update']);
    Route::delete('/user/{id}/delete', [UserController::class,'destroy']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

//});






//Route::get("/abc",[HomeController::class,'abc']);
//Route::get("/java",[HomeController::class,'java']);
//Route::get("/content" , function () {
//    return view("content");
//});


//
//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');
