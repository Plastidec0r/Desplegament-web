<?php

use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ActorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// rutes que només poden fer CRUD els editors o admins
Route::middleware(['auth', 'role:editor|admin'])->group(function () {
    Route::resource('movies', MovieController::class)->except(['index', 'show']); // si index és públic
    Route::resource('actors', ActorController::class)->except(['index']);
});

// rutes accessibles per a qualsevol usuari autenticat
Route::middleware(['auth'])->group(function () {
    Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/actors', [ActorController::class, 'index'])->name('actors.index');
    Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
    // si vols limitar la lectura també, elimina 'auth'
});



// si vols protecció completa per a tot el resource:


use App\Http\Controllers\TMDbImportController;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/tmdb/import', [TMDbImportController::class, 'import'])->name('tmdb.import');
});