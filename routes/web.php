<?php
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/espace', function (){
        $user=Auth::user();
        return match($user->role){
            'admin' => redirect()->route('admin.dashboard'),
            'encadrant' => redirect()->route('encadrant.dashboard'),
            default => redirect()->route('stagiaire.dashboard'),
        };
    })->name("espace");
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::resource('programmes', ProgramController::class)->parameters(['programmes' => 'program'])->names('programs')->except('show');
    });

    Route::middleware('role:encadrant')->prefix('encadrant')->name('encadrant.')->group(function () {
    Route::view('/', 'encadrant.dashboard')->name('dashboard');
    });

    Route::middleware('role:stagiaire')->prefix('stagiaire')->name('stagiaire.')->group(function () {
        Route::view('/', 'stagiaire.dashboard')->name('dashboard');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
