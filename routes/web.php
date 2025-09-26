<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/u/{slug}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/u/{slug}/vcard', [ProfileController::class, 'vcard'])->name('profile.vcard');
