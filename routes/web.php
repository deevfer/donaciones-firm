<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\CmsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DonationController::class, 'index'])->name('donations.index');
Route::post('/donations/progress', [DonationController::class, 'save'])->name('donations.progress');
Route::get('/checkout', [DonationController::class, 'checkout'])->name('donations.checkout');
Route::get('/gracias', [DonationController::class, 'thankYou'])->name('donations.thank-you');
Route::get('/donacion-personalizada/{token}', [DonationController::class, 'customDonationLink'])->name('donations.custom.link');
Route::get('/donaciones/{donation}/cancelar-cobros-automaticos', [DonationController::class, 'cancelRecurringCharges'])
    ->middleware('signed:relative')
    ->name('donations.recurring.cancel-public');
Route::post('/checkout/capture-context', [DonationController::class, 'captureContext'])->name('donations.checkout.capture-context');
Route::post('/checkout/unified-capture-context', [DonationController::class, 'unifiedCaptureContext'])->name('donations.checkout.unified-capture-context');
Route::post('/checkout/pagar', [DonationController::class, 'pay'])->name('donations.checkout.pay');
Route::post('/checkout/secure-acceptance/preparar', [DonationController::class, 'prepareSecureAcceptance'])->name('donations.secure-acceptance.prepare');
Route::match(['get', 'post'], '/checkout/secure-acceptance/respuesta', [DonationController::class, 'secureAcceptanceResponse'])->name('donations.secure-acceptance.response');

Route::get('/cms/login', [CmsController::class, 'loginForm'])->name('cms.login');
Route::post('/cms/login', [CmsController::class, 'login'])->name('cms.login.store');

Route::middleware('auth')->prefix('cms')->name('cms.')->group(function () {
    Route::post('/logout', [CmsController::class, 'logout'])->name('logout');
    Route::get('/', [CmsController::class, 'dashboard'])->name('dashboard');
    Route::get('/donaciones', [CmsController::class, 'donations'])->name('donations');
    Route::get('/donaciones-personalizadas', [CmsController::class, 'customDonations'])->name('custom-donations');
    Route::get('/donaciones-personalizadas/crear', [CmsController::class, 'customDonationCreate'])->name('custom-donations.create');
    Route::post('/donaciones-personalizadas', [CmsController::class, 'customDonationStore'])->name('custom-donations.store');
    Route::get('/donaciones-personalizadas/{donation}/editar', [CmsController::class, 'customDonationEdit'])->name('custom-donations.edit');
    Route::put('/donaciones-personalizadas/{donation}', [CmsController::class, 'customDonationUpdate'])->name('custom-donations.update');
    Route::delete('/donaciones-personalizadas/{donation}', [CmsController::class, 'customDonationDestroy'])->name('custom-donations.destroy');
    Route::put('/donaciones/{donation}/estado', [CmsController::class, 'donationStatusUpdate'])->name('donations.status');
    Route::put('/donaciones/{donation}/recurrencia/cancelar', [CmsController::class, 'donationRecurringCancel'])->name('donations.recurring.cancel');
    Route::get('/donaciones/{donation}', [CmsController::class, 'donationShow'])->name('donations.show');
    Route::get('/montos', [CmsController::class, 'amountOptions'])->name('amount-options');
    Route::get('/montos/{donationAmountOption}/editar', [CmsController::class, 'amountOptionEdit'])->name('amount-options.edit');
    Route::put('/montos/{donationAmountOption}', [CmsController::class, 'amountOptionUpdate'])->name('amount-options.update');
    Route::get('/recurrencias', [CmsController::class, 'recurrences'])->name('recurrences');
    Route::get('/recurrencias/crear', [CmsController::class, 'recurrenceCreate'])->name('recurrences.create');
    Route::post('/recurrencias', [CmsController::class, 'recurrenceStore'])->name('recurrences.store');
    Route::get('/recurrencias/{recurrenceOption}/editar', [CmsController::class, 'recurrenceEdit'])->name('recurrences.edit');
    Route::put('/recurrencias/{recurrenceOption}', [CmsController::class, 'recurrenceUpdate'])->name('recurrences.update');
    Route::delete('/recurrencias/{recurrenceOption}', [CmsController::class, 'recurrenceDestroy'])->name('recurrences.destroy');
    Route::get('/emails', [CmsController::class, 'emails'])->name('emails');
    Route::put('/emails', [CmsController::class, 'emailsUpdate'])->name('emails.update');
    Route::get('/emails/vista-previa/fundacion', [CmsController::class, 'emailFoundationPreview'])->name('emails.preview.foundation');
    Route::get('/emails/vista-previa/donante', [CmsController::class, 'emailDonorPreview'])->name('emails.preview.donor');
    Route::get('/usuarios', [CmsController::class, 'users'])->name('users');
    Route::get('/usuarios/crear', [CmsController::class, 'userCreate'])->name('users.create');
    Route::post('/usuarios', [CmsController::class, 'userStore'])->name('users.store');
    Route::get('/usuarios/{user}/editar', [CmsController::class, 'userEdit'])->name('users.edit');
    Route::put('/usuarios/{user}', [CmsController::class, 'userUpdate'])->name('users.update');
    Route::delete('/usuarios/{user}', [CmsController::class, 'userDestroy'])->name('users.destroy');
    Route::get('/configuracion', [CmsController::class, 'settings'])->name('settings');
    Route::put('/configuracion', [CmsController::class, 'settingsUpdate'])->name('settings.update');
});
