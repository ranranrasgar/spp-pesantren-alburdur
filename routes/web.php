<?php

use \App\Http\Controllers\Web\CashBookController;
use \App\Http\Controllers\Web\CostController;
use App\Http\Controllers\Web\LogActivityController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\InMailController;
use App\Http\Controllers\Web\OutMailController;
use \App\Http\Controllers\Web\RegistrationCostController;
use App\Http\Controllers\Web\SantriController;
use \App\Http\Controllers\Web\SyahriahController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false
]);

Route::group(['middleware' => 'auth'], function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');

    // Hanya Administrator
    Route::middleware('role:Administrator')->group(function () {
        Route::resource('pengguna', UserController::class);
        Route::get('log-aktivitas', [LogActivityController::class, 'index'])->name('logs.index');
        Route::get('biaya', [CostController::class, 'index'])->name('biaya.index');
        Route::get('biaya/edit', [CostController::class, 'edit'])->name('biaya.edit');
        Route::patch('biaya/edit', [CostController::class, 'update'])->name('biaya.update');
    });

    // Administrator & Pengurus
    Route::middleware('role:Administrator,Pengurus')->group(function () {
        Route::resource('santri', SantriController::class);

        Route::prefix('pembayaran-pendaftaran')->group(function () {
            Route::get('/', [RegistrationCostController::class, 'index'])->name('registration.index');
            Route::get('/create', [RegistrationCostController::class, 'create'])->name('registration.create');
            Route::post('/', [RegistrationCostController::class, 'store'])->name('registration.store');
            Route::get('/print/{id}', [RegistrationCostController::class, 'print'])->name('registration.print');
            Route::delete('/{id}', [RegistrationCostController::class, 'destroy'])->name('registration.destroy');
        });

        Route::prefix('syahriah')->group(function () {
            Route::get('/', [SyahriahController::class, 'index'])->name('syahriah.index');
            Route::get('/create', [SyahriahController::class, 'create'])->name('syahriah.create');
            Route::post('/', [SyahriahController::class, 'store'])->name('syahriah.store');
            Route::get('/print/{id}', [SyahriahController::class, 'print'])->name('syahriah.print');
            Route::delete('/{id}', [SyahriahController::class, 'destroy'])->name('syahriah.destroy');
        });

        Route::prefix('buku-kas')->group(function () {
            Route::get('/', [CashBookController::class, 'index'])->name('buku-kas.index');
            Route::get('/debit/create', [CashBookController::class, 'createDebit'])->name('buku-kas.debit.create');
            Route::post('/debit', [CashBookController::class, 'storeDebit'])->name('buku-kas.debit.store');
            Route::get('/credit/create', [CashBookController::class, 'createCredit'])->name('buku-kas.credit.create');
            Route::post('/credit', [CashBookController::class, 'storeCredit'])->name('buku-kas.credit.store');
            Route::delete('/{id}', [CashBookController::class, 'destroy'])->name('buku-kas.destroy');
        });

        Route::resource('surat-masuk', InMailController::class);
        Route::resource('surat-keluar', OutMailController::class);
    });

    // Santri hanya bisa lihat Home + Syahriah
    Route::middleware('role:Santri')->group(function () {
        Route::get('syahriah-santri', [SyahriahController::class, 'index'])->name('syahriah.index');
        Route::get('santri.show/{id}', [SantriController::class, 'show'])->name('santri.show');
        Route::get('santri.print/{id}', [SyahriahController::class, 'print'])->name('syahriah.print');
    });
});
