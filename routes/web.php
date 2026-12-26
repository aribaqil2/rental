<?php

use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TrackingController;
use App\Http\Controllers\DriverLocationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransCallbackController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PwaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Halaman publik katalog rental, autentikasi laravel/ui, dan area admin
| yang hanya dapat diakses user login dengan is_admin = true.
|
*/

Route::get('/', [HomeController::class, 'index'])->name('homepage');
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/pwa/icons/{name}', [PwaController::class, 'icon'])
    ->where('name', '[A-Za-z0-9._-]+')
    ->name('pwa.icon');
Route::get('/offline', [PwaController::class, 'offline'])->name('pwa.offline');
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $database = 'ok';
    } catch (Throwable) {
        $database = 'error';
    }

    return response()->json(['status' => $database === 'ok' ? 'ok' : 'error', 'database' => $database],
        $database === 'ok' ? 200 : 503);
})->name('health');
Route::get('/detail/{car:slug}', [HomeController::class, 'detail'])->name('detail');
Route::get('contact', [HomeController::class, 'contact'])->name('contact');
Route::post('contact', [HomeController::class, 'contactStore'])->name('contact.store');
Route::get('about', [HomeController::class, 'about'])->name('about');
Route::get('blog', [HomeController::class, 'blog'])->name('blog');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::post('midtrans/callback', MidtransCallbackController::class)->name('midtrans.callback');

Route::middleware('auth')->group(function () {
    Route::get('booking', [OrderController::class, 'index'])->name('orders.index');
    Route::get('booking/{car:slug}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('booking/{car:slug}', [OrderController::class, 'store'])->name('orders.store');
    Route::get('booking-saya/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('booking-saya/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('booking-saya/{order}/payment-proof', [OrderController::class, 'uploadProof'])->name('orders.paymentProof');
    Route::post('booking-saya/{order}/pay-midtrans', [OrderController::class, 'payMidtrans'])->name('orders.payMidtrans');
    Route::get('booking-saya/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('booking-saya/{order}/document/{type}', [OrderController::class, 'document'])
        ->whereIn('type', ['ktp', 'sim'])->name('orders.document');

    Route::get('driver/lokasi', [DriverLocationController::class, 'index'])->name('driver.location');

    Route::get('notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');

        Route::put('cars/{car}/update-image', [CarController::class, 'updateImage'])
            ->name('cars.updateImage');
        Route::resource('cars', CarController::class);

        Route::get('messages', [MessageController::class, 'index'])
            ->name('messages.index');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])
            ->name('messages.destroy');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/transition/{status}', [AdminOrderController::class, 'transition'])
            ->whereIn('status', ['confirmed', 'rejected', 'ongoing', 'completed', 'cancelled'])
            ->name('orders.transition');
        Route::post('payments/{payment}/verify', [AdminOrderController::class, 'verifyPayment'])
            ->name('payments.verify');
        Route::get('orders/{order}/document/{type}', [AdminOrderController::class, 'document'])
            ->whereIn('type', ['ktp', 'sim'])->name('orders.document');
        Route::get('payments/{payment}/proof', [AdminOrderController::class, 'proof'])
            ->name('payments.proof');

        Route::get('tracking', [TrackingController::class, 'index'])->name('tracking.index');
        Route::get('tracking/data', [TrackingController::class, 'data'])->name('tracking.data');
        Route::post('tracking/cars/{car}/token', [TrackingController::class, 'regenerateToken'])
            ->name('tracking.token');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
