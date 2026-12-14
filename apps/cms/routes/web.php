<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\InstanceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'studio');
Route::get('/ios', fn () => view('ios-install', [
    'ipaAvailable' => is_file(public_path('downloads/Avenzia-iOS.ipa')),
]));
Route::get('/.well-known/avenzia-socials', [InstanceController::class, 'discovery']);
Route::get('/install', [InstallController::class, 'show']);
Route::post('/install', [InstallController::class, 'advance'])->middleware('throttle:20,1');
Route::prefix('session')->group(function () {
    Route::post('/login', [AccountController::class, 'loginWeb'])->middleware('throttle:8,1');
    Route::post('/register', [AccountController::class, 'registerWeb'])->middleware('throttle:8,1');
    Route::post('/logout', [AccountController::class, 'logoutWeb'])->middleware('auth:web');
});
