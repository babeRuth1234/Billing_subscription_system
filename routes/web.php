<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\SubscriptionController;
Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});


Route::get('/sandbox', [\App\Http\Controllers\SandboxController::class, 'index'])->name('sandbox.index');
Route::post('/sandbox/subscribe', [\App\Http\Controllers\SandboxController::class, 'subscribe']);
Route::post('/sandbox/cancel', [\App\Http\Controllers\SandboxController::class, 'cancel']);
Route::post('/sandbox/fast-forward', [\App\Http\Controllers\SandboxController::class, 'fastForward']);
Route::post('/sandbox/run-cron', [\App\Http\Controllers\SandboxController::class, 'runCron']);
Route::post('/sandbox/payment-success', [\App\Http\Controllers\SandboxController::class, 'paymentSuccess']);
Route::post('/sandbox/payment-failure', [\App\Http\Controllers\SandboxController::class, 'paymentFailure']);
Route::post('/sandbox/3-strike-nuke', [\App\Http\Controllers\SandboxController::class, 'threeStrikeNuke']);
Route::post('/sandbox/add-usage', [\App\Http\Controllers\SandboxController::class, 'addUsage']);


Route::post('/subscribe', [SubscriptionController::class, 'store'])->middleware('auth');

require __DIR__.'/settings.php';
