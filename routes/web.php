<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\KuisionerController;
use App\Http\Controllers\ItLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/rules', [RuleController::class, 'index'])->name('rules.index');

    Route::post('/kuisioner/start', [KuisionerController::class, 'start'])->name('kuisioner.start');
    Route::get('/kuisioner', [KuisionerController::class, 'index'])->name('kuisioner.index');
    Route::post('/kuisioner/cabang', [KuisionerController::class, 'storeCabang'])->name('kuisioner.storeCabang');
    Route::get('/kuisioner/history-cabang', [KuisionerController::class, 'historyCabang'])->name('kuisioner.historyCabang');
    Route::post('/kuisioner/store-history', [KuisionerController::class, 'storeHistoryCabang'])->name('kuisioner.storeHistoryCabang');
    Route::get('/kuisioner/pertanyaan', [KuisionerController::class, 'pertanyaan'])->name('kuisioner.pertanyaan');
    Route::get('/kuisioner/keep-alive', [KuisionerController::class, 'keepAlive'])->name('kuisioner.keepAlive');
    Route::post('/kuisioner/client-error', [KuisionerController::class, 'reportClientError'])->name('kuisioner.clientError');
    Route::post('/kuisioner/store-cabang-jawaban', [KuisionerController::class, 'storeCabangJawaban'])->name('kuisioner.storeCabangJawaban');
    Route::post('/kuisioner/submit', [KuisionerController::class, 'submitAll'])->name('kuisioner.submitAll');
    Route::get('/kuisioner/data', [KuisionerController::class, 'getData'])->name('kuisioner.getData');

    Route::middleware('report.role')->prefix('rekap')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('report.index');
        Route::get('/data', [ReportController::class, 'getData'])->name('report.data');

        Route::get('/status', [StatusController::class, 'index'])->name('status.index');
        Route::get('/status/data', [StatusController::class, 'getData'])->name('status.data');
    });

    Route::middleware('it.access')->prefix('it')->group(function () {
        Route::get('/logs', [ItLogController::class, 'index'])->name('it.logs.index');
        Route::get('/logs/users', [ItLogController::class, 'searchUsers'])->name('it.logs.users');
    });
});

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return LoginController::isItAdmin(auth()->user()?->nip)
        ? redirect()->route('it.logs.index')
        : redirect()->route('rules.index');
});
