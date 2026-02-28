<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class , 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');

    // Contents module
    Route::resource('contents', \App\Http\Controllers\ContentController::class);
    Route::post('/contents/{content}/regenerate', [\App\Http\Controllers\ContentController::class , 'regenerate'])
        ->name('contents.regenerate')
        ->can('update', 'content');
    // Campaigns module
    Route::resource('campaigns', \App\Http\Controllers\CampaignController::class);
    Route::post('/campaigns/{campaign}/test', [\App\Http\Controllers\CampaignController::class , 'sendTest'])
        ->name('campaigns.test')
        ->can('test', 'campaign');
});


require __DIR__ . '/auth.php';