<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\RelasiController;
use App\Models\Buku;
use App\Models\Fakultas;
use App\Models\Komunitas;

Route::get('/relasi/one-to-one', [RelasiController::class, 'oneToOne']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/1', function () {
    return view('pertemuan-3');
});

Route::get('/2', function () {
    return view('belajar');
});

Route::get('/debug-buku', [BukuController::class, 'debugBuku']);
Route::get('/quiz/F1E324009', [QuizController::class, 'tampilkan_quiz']);
Route::get('/relasi/one-to-many', [RelasiController::class, 'oneToMany'])->name('relasi.one-to-many');
Route::get('/relasi/many_to_many', [RelasiController::class, 'manyToMany']);