<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\PendaftarController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Middleware\AdminAuth;

// --- HALAMAN UMUM ---
Route::get('/', [EventController::class, 'index']);
Route::get('/all-events', [EventController::class, 'allEvents'])->name('events.all');
Route::get('/daftar', function () {
    return view('pendaftaran');
});
Route::post('/daftar-simpan', [PendaftarController::class, 'store'])->name('daftar.store');

// --- SISTEM LOGIN MANUAL ---
// Gunakan nama 'login' supaya serasi dengan insting Laravel
Route::get('/login-admin', function () {
    return view('login'); 
})->name('login'); 

Route::post('/login-admin', function (Request $request) {
    if ($request->email == 'adminavento@gmail.com' && $request->password == 'admincantik') {
        session(['is_admin' => true]);
        return redirect()->route('admin.index');
    }
    return back()->with('error', 'Email atau Password salah!');
})->name('login.post');

Route::post('/logout-admin', function () {
    session()->forget('is_admin');
    return redirect('/');
})->name('logout.admin');

// --- PROTEKSI ADMIN ---
Route::middleware([AdminAuth::class])->group(function () {
Route::get('/admin', [EventController::class, 'adminIndex'])->name('admin.index');
Route::post('/admin/add', [EventController::class, 'store'])->name('event.store');
Route::post('/admin/status/{id}', [EventController::class, 'toggleStatus'])->name('event.status');

// Sesuaikan dengan nama Controller yang kamu gunakan untuk pendaftaran
Route::delete('/admin/pendaftar/{id}', [PendaftarController::class, 'destroy'])->name('pendaftar.destroy');
Route::post('/pendaftaran/store', [PendaftarController::class, 'store'])->name('pendaftaran.store');
Route::put('/admin/event/{id}', [EventController::class, 'update'])->name('event.update');
Route::delete('/admin/event/{id}', [EventController::class, 'destroy'])->name('event.destroy');
});