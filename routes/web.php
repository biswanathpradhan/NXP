<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Provider\OrderController;
use App\Http\Controllers\Provider\ProductController;
use App\Http\Controllers\Provider\InventoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\ProviderController as AdminProviderController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/test-css', function () {
    return view('test-css');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Product Management
    Route::resource('products', AdminProductController::class);
    Route::post('products/{product}/adjust-stock', [AdminProductController::class, 'adjustStock'])->name('products.adjust-stock');
    
            // Patient Management
            Route::resource('patients', AdminPatientController::class);
            Route::get('patients/{patient}/renewal-data', [AdminPatientController::class, 'getRenewalData'])->name('patients.renewal-data');
            Route::post('patients/{patient}/send-renewal', [AdminPatientController::class, 'sendRenewalInvoice'])->name('patients.send-renewal');
            Route::get('patients/{patient}/renewal-invoice', [AdminPatientController::class, 'viewRenewalInvoice'])->name('patients.renewal-invoice');
            Route::post('patients/bulk-renewal', [AdminPatientController::class, 'bulkRenewalInvoices'])->name('patients.bulk-renewal');
            Route::get('patients/{patient}/documents/{type}/{filename}', [AdminPatientController::class, 'viewDocument'])->name('patients.documents.view');
    
    // Provider Management
    Route::resource('providers', AdminProviderController::class);
});

// Patient routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [\App\Http\Controllers\Patient\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\Patient\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/renewal-invoice', [\App\Http\Controllers\Patient\ProfileController::class, 'renewalInvoice'])->name('renewal-invoice');
    Route::get('/payment', [\App\Http\Controllers\Patient\ProfileController::class, 'payment'])->name('payment');
    Route::get('/documents/{patientId}/{type}/{filename}', [\App\Http\Controllers\Patient\ProfileController::class, 'viewDocument'])->name('documents.view');
});

// Notification routes
Route::middleware('auth')->group(function () {
    Route::post('/notifications/{notification}/mark-read', function(\App\Models\Notification $notification) {
        $notification->markAsRead();
        return response()->json(['success' => true]);
    })->name('notifications.mark-read');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Provider routes
    Route::prefix('provider')->name('provider.')->middleware('rate.limit:provider,100')->group(function () {
        // Profile
        Route::get('/profile', [\App\Http\Controllers\Provider\ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [\App\Http\Controllers\Provider\ProfileController::class, 'update'])->name('profile.update');
        
        // Orders
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->middleware('rate.limit:order.create,20')->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->middleware('rate.limit:order.cancel,10')->name('orders.cancel');
        Route::patch('/orders/bulk-cancel', [OrderController::class, 'bulkCancel'])->middleware('rate.limit:order.cancel,10')->name('orders.bulk-cancel');
        
        // Products
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    });
});

require __DIR__.'/auth.php';
