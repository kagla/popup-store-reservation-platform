<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WaitingQueueController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PopupStoreController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CheckinController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StoreController::class, 'index'])->name('home');

Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');
Route::get('/stores/{store}/time-slots', [StoreController::class, 'timeSlots'])->name('stores.time-slots');

Route::get('/dashboard', function () {
    $reservations = auth()->user()->reservations()
        ->with(['timeSlot.popupStore'])
        ->latest()
        ->limit(5)
        ->get();
    $queues = auth()->user()->waitingQueues()
        ->with('popupStore')
        ->whereIn('status', ['waiting', 'notified'])
        ->get();
    return view('dashboard', compact('reservations', 'queues'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Payment
    Route::get('/payment/{reservation}/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/fail', [PaymentController::class, 'fail'])->name('payment.fail');

    // Waiting Queue
    Route::post('/waiting/{store}/join', [WaitingQueueController::class, 'join'])->name('waiting.join');
    Route::get('/waiting/status', [WaitingQueueController::class, 'status'])->name('waiting.status');
    Route::post('/waiting/{queue}/cancel', [WaitingQueueController::class, 'cancel'])->name('waiting.cancel');
});

// Payment callbacks (이니시스에서 직접 호출 - auth 불필요)
Route::post('/payment/return', [PaymentController::class, 'paymentReturn'])->name('payment.return');
Route::get('/payment/close', [PaymentController::class, 'close'])->name('payment.close');

// Admin routes
Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('stores', PopupStoreController::class)->except(['show']);
        Route::resource('stores.products', ProductController::class)->except(['show']);
        Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
        Route::post('/checkin/verify', [CheckinController::class, 'verify'])->name('checkin.verify');
        Route::get('/checkin/verify/{id}', [CheckinController::class, 'verify'])->name('checkin.verify.qr');
    });

require __DIR__.'/auth.php';
