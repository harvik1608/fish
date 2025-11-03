<?php
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\AdminController;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\FishController;

    Route::get('/', function () {
        return view('login');
    });
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::post('/submit-login',[AdminController::class, 'submit_login'])->name('submit.login');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('fishes', FishController::class);
        Route::get('/load-fishes', [FishController::class, 'load'])->name('load.fish');
    });
