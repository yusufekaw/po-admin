<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Organisasi\Index as OrganisasiIndex;
use App\Livewire\Operasional\Index as OperasionalIndex;
use App\Livewire\Jadwal\Index as JadwalIndex;
use App\Livewire\Operasional\TrayekDetail as TrayekDetail;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::get('/organisasi', OrganisasiIndex::class)->name('organisasi');
    Route::get('/operasional', OperasionalIndex::class)->name('operasional');
    Route::get('/operasional/trayek/{trayek}/detail', TrayekDetail::class)->name('operasional.trayek.detail');
    Route::get('/jadwal', JadwalIndex::class)->name('jadwal');
});

/*
Route::middleware(['auth'])->group(function () {
        Route::get('/organisasi', OrganisasiIndex::class)->name('organisasi');
        Route::get('/operasional', OperasionalIndex::class)->name('operasional');
        Route::get('/operasional/trayek/{trayek}/detail', TrayekDetail::class)
        ->name('operasional.trayek.detail');
});*/
/*Route::middleware(['auth'])->group(function () {

    Route::middleware('permission:dashboard.view')->group(function () {
        Route::get('/dashboard', DashboardPage::class)->name('dashboard');
    });

    Route::prefix('master-office')->middleware('permission:divisi.manage|sdm.manage')->group(function () {
        Route::get('/divisi-jabatan', DivisiJabatanPage::class)->name('master-office.divisi-jabatan');
        Route::get('/sdm-user', SdmUserPage::class)->name('master-office.sdm-user');
    });

    Route::prefix('master-operasional')->middleware('permission:armada.manage')->group(function () {
        Route::get('/armada', ArmadaPage::class)->name('master-operasional.armada');
        Route::get('/trayek', TrayekPage::class)->name('master-operasional.trayek');
        Route::get('/trayek/{trayek}/rute-tarif', TrayekRuteTarifPage::class)->name('master-operasional.trayek.rute-tarif');
    });

    Route::middleware('permission:penjadwalan.manage')->group(function () {
        Route::get('/penjadwalan', PenjadwalanPage::class)->name('penjadwalan');
    });

    Route::middleware('permission:setoran.manage')->group(function () {
        Route::get('/setoran', SetoranPage::class)->name('setoran');
    });
});*/

require __DIR__.'/auth.php';
