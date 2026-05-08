<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LansiaController;
use App\Http\Controllers\UserController;
use App\Models\Lansia;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {

    $totalLansia = Lansia::count();
    $totalUser   = User::count();

    // DATA LANSIA TERBARU
    $lansias = Lansia::latest()->get();

    return view('dashboard', compact(
        'totalLansia',
        'totalUser',
        'lansias'
    ));

})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {

    // DATA LANSIA
    Route::resource('lansia', LansiaController::class);

    // USER MANAGEMENT
    Route::get('/users', [UserController::class, 'index'])->name('users');

    Route::get('/users/delete/{id}', [UserController::class, 'destroy'])
        ->name('users.delete');

    // ROLE & IZIN
    Route::get('/role', function () {
        return view('role');
    })->name('role');

    // NOTIFIKASI
    Route::get('/notif', function () {
        return view('notif');
    })->name('notif');

    // MAP
    Route::get('/map', function () {

        $lansias = Lansia::all();

        return view('map', compact('lansias'));

    })->name('map');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';