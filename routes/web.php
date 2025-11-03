<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExportController;

// Frontend Routes
Route::get('/', [CoffeeController::class, 'index'])->name('home');
Route::get('/about', [CoffeeController::class, 'about'])->name('about');
Route::get('/services', [CoffeeController::class, 'services'])->name('services');
Route::get('/testimonials', [CoffeeController::class, 'testimonials'])->name('testimonials');
Route::get('/contact', [CoffeeController::class, 'contact'])->name('contact');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Profile Management Routes
    Route::get('/profile', [AdminController::class, 'profileIndex'])->name('profile.index');
    Route::get('/profile/edit', [AdminController::class, 'profileEdit'])->name('profile.edit');
    Route::put('/profile', [AdminController::class, 'profileUpdate'])->name('profile.update');
    
    // Services Management Routes
    Route::get('/services', [AdminController::class, 'servicesIndex'])->name('services.index');
    Route::get('/services/create', [AdminController::class, 'servicesCreate'])->name('services.create');
    Route::post('/services', [AdminController::class, 'servicesStore'])->name('services.store');
    Route::get('/services/{service}/edit', [AdminController::class, 'servicesEdit'])->name('services.edit');
    Route::put('/services/{service}', [AdminController::class, 'servicesUpdate'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'servicesDestroy'])->name('services.destroy');
    
    // FAQ Management Routes
    Route::get('/faq', [AdminController::class, 'faqIndex'])->name('faq.index');
    Route::get('/faq/create', [AdminController::class, 'faqCreate'])->name('faq.create');
    Route::post('/faq', [AdminController::class, 'faqStore'])->name('faq.store');
    Route::get('/faq/{faq}/edit', [AdminController::class, 'faqEdit'])->name('faq.edit');
    Route::put('/faq/{faq}', [AdminController::class, 'faqUpdate'])->name('faq.update');
    Route::delete('/faq/{faq}', [AdminController::class, 'faqDestroy'])->name('faq.destroy');
    
    // Coffee Menu Routes
    Route::resource('coffee-menu', CoffeeController::class, [
        'names' => [
            'index' => 'coffee.index',
            'create' => 'coffee.create',
            'store' => 'coffee.store',
            'edit' => 'coffee.edit',
            'update' => 'coffee.update',
            'destroy' => 'coffee.destroy'
        ]
    ]);
    
    // Export Routes
    Route::prefix('export')->name('export.')->group(function () {
        // Services Export
        Route::get('/services/excel', [ExportController::class, 'exportServicesExcel'])->name('services.excel');
        Route::get('/services/pdf', [ExportController::class, 'exportServicesPdf'])->name('services.pdf');
        
        // FAQ Export
        Route::get('/faq/excel', [ExportController::class, 'exportFaqExcel'])->name('faq.excel');
        Route::get('/faq/pdf', [ExportController::class, 'exportFaqPdf'])->name('faq.pdf');
        
        // Coffee Menu Export
        Route::get('/coffee/excel', [ExportController::class, 'exportCoffeeExcel'])->name('coffee.excel');
        Route::get('/coffee/pdf', [ExportController::class, 'exportCoffeePdf'])->name('coffee.pdf');
        
        // All Data Export
        Route::get('/all/excel', [ExportController::class, 'exportAllExcel'])->name('all.excel');
        Route::get('/all/pdf', [ExportController::class, 'exportAllPdf'])->name('all.pdf');
    });
});