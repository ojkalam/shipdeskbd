<?php

use App\Http\Controllers\Billing\BillingController;
use App\Http\Controllers\Billing\BkashCallbackController;
use App\Http\Controllers\Billing\CheckoutController;
use App\Http\Controllers\Billing\SslcommerzCallbackController;
use App\Http\Controllers\Members\AcceptInvitationController;
use App\Http\Controllers\Members\InvitationController;
use App\Http\Controllers\Members\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::patch('/members/{member}/deactivate', [MemberController::class, 'deactivate'])->name('members.deactivate');
    Route::patch('/members/{member}/activate', [MemberController::class, 'activate'])->name('members.activate');
    Route::post('/members/invitations', [InvitationController::class, 'store'])->name('members.invitations.store');
    Route::delete('/members/invitations/{invitation}', [InvitationController::class, 'destroy'])->name('members.invitations.destroy');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/checkout', [CheckoutController::class, 'store'])->name('billing.checkout');
});

// Payment gateway callbacks: hit by the gateways / user redirects, no session auth.
Route::post('/billing/callbacks/sslcommerz/{outcome}', [SslcommerzCallbackController::class, 'handle'])
    ->name('billing.callbacks.sslcommerz');
Route::post('/billing/callbacks/sslcommerz-ipn', [SslcommerzCallbackController::class, 'ipn'])
    ->name('billing.callbacks.sslcommerz-ipn');
Route::get('/billing/callbacks/bkash', BkashCallbackController::class)
    ->name('billing.callbacks.bkash');

Route::middleware('guest')->group(function () {
    Route::get('/invitations/{token}', [AcceptInvitationController::class, 'show'])->name('invitations.accept.show');
    Route::post('/invitations/{token}', [AcceptInvitationController::class, 'store'])->name('invitations.accept.store');
});

require __DIR__.'/auth.php';
