<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;


Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/cara-kerja', function () {
    return view('how-it-works');
})->name('how-it-works');

Route::get('/cek-user', function() {
    if (auth()->check()) {
        return response()->json([
            'logged_in' => true,
            'user_id' => auth()->user()->id,
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'role' => auth()->user()->role,
        ]);
    }
    return response()->json(['logged_in' => false]);
});

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::middleware(['auth'])->get('/dashboard', function () {

    $data = \App\Models\Pengaduan::where('user_id', auth()->id())->latest()->get();

    return view('dashboard', compact('data'));

})->name('dashboard');

Route::middleware(['auth'])->prefix('pengaduan')->group(function () {

    Route::get('/', [PengaduanController::class, 'create'])
        ->name('pengaduan.create');

    Route::post('/', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');
});

Route::patch('/admin/pengaduan/{id}/status', [AdminPengaduanController::class, 'updateStatus'])
    ->name('pengaduan.updateStatus');

Route::middleware(['auth','admin'])->prefix('admin')->group(function () {

    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::prefix('pengaduan')->group(function () {

        Route::get('/', [AdminPengaduanController::class, 'index'])
            ->name('admin.pengaduan.index');

        Route::delete('/{id}', [AdminPengaduanController::class, 'destroy'])
            ->name('admin.pengaduan.destroy');

    });

});


require __DIR__.'/auth.php';