<?php
use App\Models\Project;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController; 

/*
|--------------------------------------------------------------------------
| JALUR PUBLIK (Bisa diakses siapa saja)
|--------------------------------------------------------------------------
*/
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// Halaman utama (List Proyek)
Route::get('/tentang', [PortfolioController::class, 'about'])->name('about');
Route::get('/kontak', [PortfolioController::class, 'contact'])->name('contact');

// Halaman Detail Proyek (Dengan perbaikan whereNumber)
Route::get('/proyek/{id}', [PortfolioController::class, 'show'])
    ->name('detail.proyek')
    ->whereNumber('id');

Route::post('/kontak/kirim', [PortfolioController::class, 'kirimEmail'])->name('contact.send');

Route::middleware(['auth'])->group(function () {

    Route::get('/proyek/tambah', [PortfolioController::class, 'create'])->name('proyek.create');
    Route::post('/proyek', [PortfolioController::class, 'store'])->name('proyek.store');
    Route::get('/proyek/{id}/edit', [PortfolioController::class, 'edit'])->name('proyek.edit');
    Route::put('/proyek/{id}', [PortfolioController::class, 'update'])->name('proyek.update');
    Route::delete('/proyek/{id}', [PortfolioController::class, 'destroy'])->name('proyek.destroy');
    Route::get('/dashboard', function () {
        $jumlah = Project::count();

        return view('dashboard', ['total' => $jumlah]); 
    })->name('dashboard');

    // 3. Fitur Profil User (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    });

// Jalur Otentikasi (Login/Register)
require __DIR__.'/auth.php';