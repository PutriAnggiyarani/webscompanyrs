<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/penghargaan', function () {
    return view('penghargaan');
})->name('penghargaan');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/informasi', function () {
    return view('informasi');
})->name('informasi');

Route::get('/daftar-online', function () {
    return view('daftar');
})->name('daftar');

use App\Http\Controllers\RegistrationController;
Route::post('/api/patient/search', [RegistrationController::class, 'searchPatient']);
Route::post('/api/patient/store', [RegistrationController::class, 'storeNewPatient']);
Route::post('/api/patient/insurance', [RegistrationController::class, 'updateInsurance']);
Route::post('/api/registration/store', [RegistrationController::class, 'storeRegistration']);
Route::get('/api/registration/pdf/{id}', [RegistrationController::class, 'downloadPDF'])->name('registration.pdf');
