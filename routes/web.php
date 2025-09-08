<?php
declare(strict_types = 1);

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
use App\Http\Controllers\CompareController;
use App\Http\Controllers\DefaultDocumentsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentHistoryController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceivedAmountsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\TravelAgencyController;
use App\Http\Controllers\TravelerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/reset-permission', [HomeController::class, 'resetSuperAdminPermission'])->name('superAdminPermissionReset');
Route::post('/check-email', [PartnerController::class, 'checkEmail'])->name('checkPartnerEmail');
Route::get('/', [HomeController::class, 'home'])->name('public.home');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('public.pricing');
Route::get('/about', [HomeController::class, 'about'])->name('public.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('public.contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('public.contact.submit');
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    // Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    // Forgot password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    // Reset password
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});
Route::middleware('auth')->group(function () {
    Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/invoice/{invoice_id}/preview', [InvoiceController::class, 'download'])->name('previewInvoice');
    Route::get('/invoice/{invoice_id}/download', [InvoiceController::class, 'download'])->name('downloadInvoice');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payments');
    Route::get('/payment/listing', [PaymentController::class, 'listing'])->name('paymentListing');
    Route::get('/partner', [PartnerController::class, 'index'])->name('partner');
    Route::get('/partner/create', [PartnerController::class, 'create'])->name('partner.create');
    Route::post('/partner/store', [PartnerController::class, 'store'])->name('partner.store');
    Route::get('/partner/listing', [PartnerController::class, 'listing'])->name('partnerListing');
    Route::get('/partner/{id}/edit', [PartnerController::class, 'edit'])->name('partner.edit');
    Route::put('partner/{id}/update', [PartnerController::class, 'update'])->name('partner.update');
    Route::delete('/partner/{id}/delete', [PartnerController::class, 'destroy'])->name('partner.destroy');

    Route::get('/travel-agency', [TravelAgencyController::class, 'index'])->name('travel-agency');
    Route::get('/travel-agency/create', [TravelAgencyController::class, 'create'])->name('travel-agency.create');
    Route::post('/travel-agency/store', [TravelAgencyController::class, 'store'])->name('travel-agency.store');
    Route::get('/travel-agency/listing', [TravelAgencyController::class, 'listing'])->name('travelAgencyListing');
    Route::get('/travel-agency/{id}/edit', [TravelAgencyController::class, 'edit'])->name('travel-agency.edit');
    Route::put('/travel-agency/{id}/update', [TravelAgencyController::class, 'update'])->name('travel-agency.update');
    Route::delete('/travel-agency/{id}/delete', [TravelAgencyController::class, 'destroy'])->name('travel-agency.destroy');
    // Default Documents Route
    Route::get('/default-documents', [DefaultDocumentsController::class, 'index'])->name('default-documents');
    Route::get('/default-documents/create', [DefaultDocumentsController::class, 'create'])->name('default-documents.create');
    Route::post('/default-documents/store', [DefaultDocumentsController::class, 'store'])->name('default-documents.store');
    Route::get('/default-documents/listing', [DefaultDocumentsController::class, 'listing'])->name('default-documents.listing');
    Route::get('/default-documents/{id}/edit', [DefaultDocumentsController::class, 'edit'])->name('default-documents.edit');
    Route::put('/default-documents/{id}/update', [DefaultDocumentsController::class, 'update'])->name('default-documents.update');
    Route::delete('/default-documents/{id}', [DefaultDocumentsController::class, 'destroy'])->name('default-documents.destroy');

    Route::get('/company', [CompanyController::class, 'index'])->name('company');
    Route::get('/company/listing', [CompanyController::class, 'companyListing'])->name('companyListing');
    Route::get('/company/{id}/edit', [CompanyController::class, 'edit'])->name('company.edit');
    Route::get('/company/{id}/documents', [CompanyController::class, 'documents'])->name('company.documents');
    Route::put('/company/{id}/update', [CompanyController::class, 'update'])->name('company.update');
    Route::post('/company/{id}/file-upload', [CompanyController::class, 'fileUpload'])->name('company.file-upload');
    Route::delete('/company/{id}/delete', [CompanyController::class, 'destroy'])->name('company.destroy');
    Route::get('/dropdown', [CompanyController::class, 'dropDown'])->name('company.dropdown');
    Route::get('/client', [ClientController::class, 'index'])->name('clients');
    Route::get('/client/listing', [ClientController::class, 'clientListing'])->name('clientListing');
    Route::get('/client/search', [ClientController::class, 'search'])->name('clientSearch');
    Route::get('/client/{id}/details', [ClientController::class, 'details'])->name('clientDetails');
    Route::get('/client/{id}/due-payment-template', [ClientController::class, 'duePaymentTemplate'])->name('client.due.payment.template');
    Route::get('/client/{id}/email-template', [ClientController::class, 'emailTemplate'])->name('client.email.template');
    Route::get('/client/{id}/edit', [ClientController::class, 'edit'])->name('client.edit');
    Route::post('/client/{id}/update', [ClientController::class, 'update'])->name('client.update');
    Route::post('/client/{id}/file-upload', [ClientController::class, 'fileUpload'])->name('client.file-upload');
    Route::delete('/client/{id}/delete', [ClientController::class, 'destroy'])->name('client.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::post('/payment/{id?}/update', [PaymentController::class, 'update'])->name('payment.update')->middleware('auth');
Route::group(['middleware' => ['auth', 'permission']], function () {
    Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoices');
    Route::get('/invoice/search', [InvoiceController::class, 'search'])->name('searchInvoices');
    Route::get('/invoice/{client_id}/create-invoice', [InvoiceController::class, 'create'])->name('invoice.create');
    Route::post('/invoice/{client_id}/create-invoice', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::get('/invoice/{id}/edit', [InvoiceController::class, 'edit'])->name('invoice.edit');
    Route::get('/invoice/{invoice_id}/update', [InvoiceController::class, 'update'])->name('invoice.update');
    Route::delete('/invoice/{id}/delete', [InvoiceController::class, 'delete'])->name('invoice.delete');
    Route::get('/payment/{id}/create', [PaymentController::class, 'edit'])->name('payment.create');
    Route::get('/payment/{id}/edit', [PaymentController::class, 'edit'])->name('payment.edit');
    Route::delete('/payment/{id}/delete', [PaymentController::class, 'destroy'])->name('payment.destroy');
    Route::resource('service-types', ServiceTypeController::class);
    Route::get('/user', [UserController::class, 'index'])->name('users');
    Route::get('/user/listing', [UserController::class, 'userListing'])->name('user.listing');
    Route::get('/user/{id}/details', [UserController::class, 'details'])->name('user.details');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::post('/user/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}/delete', [UserController::class, 'destroy'])->name('user.destroy');
    Route::resource('roles', RolesController::class)->names([
                                                                'index'   => 'roles.index',
                                                                'create'  => 'roles.create',
                                                                'store'   => 'roles.store',
                                                                'show'    => 'roles.show',
                                                                'edit'    => 'roles.edit',
                                                                'update'  => 'roles.update',
                                                                'destroy' => 'roles.destroy',
                                                            ]);
    Route::resource('permissions', PermissionsController::class)->names([
                                                                            'index'   => 'permissions.index',
                                                                            'create'  => 'permissions.create',
                                                                            'store'   => 'permissions.store',
                                                                            'destroy' => 'permissions.destroy',
                                                                        ]);
    Route::get('/receivedAmounts', [ReceivedAmountsController::class, 'index'])->name('receivedAmounts');
    Route::get('/receivedAmount/{id}/edit', [ReceivedAmountsController::class, 'edit'])->name('receivedAmount.edit');
    Route::post('/receivedAmount/{id}/update', [ReceivedAmountsController::class, 'update'])->name('receivedAmount.update');
    Route::delete('/receivedAmount/{id}/destroy', [ReceivedAmountsController::class, 'destroy'])->name('receivedAmount.destroy');
    Route::get('/receivedAmount/search', [ReceivedAmountsController::class, 'search'])->name('receivedAmounts.search');
    Route::get('/compare', [CompareController::class, 'index'])->name('compare');
    Route::get('/payment-history', [PaymentHistoryController::class, 'index'])->name('payment.history');
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('travelers', TravelerController::class)->names([
                                                                           'index'   => 'travelers.index',
                                                                           'create'  => 'travelers.create',
                                                                           'store'   => 'travelers.store',
                                                                           'show'    => 'travelers.show',
                                                                           'edit'    => 'travelers.edit',
                                                                           'update'  => 'travelers.update',
                                                                           'destroy' => 'travelers.destroy',
                                                                       ]);
    });
    Route::middleware(['role:admin|super_admin'])->group(function () {
        Route::get('/traveler-profile', [TravelerController::class, 'profile'])->name('traveler.profile');
        Route::put('/traveler-profile', [TravelerController::class, 'updateProfile'])->name('traveler.profile.update');
    });
});


