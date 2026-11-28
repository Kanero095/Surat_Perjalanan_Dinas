<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpmDocumentController;
use App\Http\Controllers\UserController;
use App\Models\SpmDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $countsByType = SpmDocument::query()
        ->selectRaw('jenis_surat, COUNT(*) as total')
        ->groupBy('jenis_surat')
        ->pluck('total', 'jenis_surat');

    $stats = [
        'total' => (int) $countsByType->sum(),
        'surat_1' => (int) ($countsByType['surat_1'] ?? 0),
        'surat_2' => (int) ($countsByType['surat_2'] ?? 0),
        'keduanya' => (int) ($countsByType['keduanya'] ?? 0),
    ];

    $recentDocuments = SpmDocument::query()
        ->with('user')
        ->latest()
        ->limit(5)
        ->get();

    return view('dashboard', [
        'stats' => $stats,
        'recentDocuments' => $recentDocuments,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('spm/{spmDocument}/pdf', [SpmDocumentController::class, 'exportPdf'])->name('spm.pdf');
    Route::get('spm/{spmDocument}/word', [SpmDocumentController::class, 'exportWord'])->name('spm.word');

    Route::resource('spm', SpmDocumentController::class)
        ->parameters(['spm' => 'spmDocument'])
        ->except(['show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
});

require __DIR__.'/auth.php';
