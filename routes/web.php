<?php

use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\MonitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/shop', [MarketplaceController::class, 'shop'])->name('shop');
Route::get('/listings/{listing}', [MarketplaceController::class, 'show'])->name('listings.show');
Route::get('/monitor', [MonitorController::class, 'index'])->name('monitor.index');

// Interactive UI previews for upcoming Phase 2 (Customer Auth) and Phase 3 (Owner-Only Admin Panel).
Route::view('/admin', 'previews.admin')->name('admin.preview');
Route::view('/account', 'previews.auth')->name('auth.preview');
