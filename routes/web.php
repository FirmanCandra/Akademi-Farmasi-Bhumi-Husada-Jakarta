<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\TendikController;
use App\Http\Controllers\Admin\SpotlightProgramController;
use App\Http\Controllers\Admin\SpotlightItemController;
use App\Http\Controllers\SpotlightPublicController;
use App\Models\ContactMessage;

// +++ Tambahan
use App\Http\Controllers\Admin\HeaderSlideController;

/* ---------- Publik ---------- */

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');

Route::view('/profil', 'profil');
Route::view('/sejarah', 'sejarah');
Route::view('/visimisi', 'visimisi');
Route::get('/struktur', [StrukturController::class, 'index'])->name('struktur');
Route::view('/akreditasi', 'akreditasi');
Route::view('/lambang', 'lambang');
Route::view('/kompetensi', 'kompetensi');
Route::view('/upm', 'upm');
Route::view('/adia', 'adia');
Route::view('/ppks', 'ppks');
Route::view('/farmasi', 'farmasi');
Route::view('/kontak', 'kontak');

Route::post('/contact', function (Request $r) {
    $r->validate([
        'name'    => 'required',
        'email'   => 'required|email',
        'message' => 'required|min:10',
        'subject' => 'nullable',
    ]);
    ContactMessage::create($r->only('name', 'email', 'subject', 'message'));
    return back()->with('ok', 'Pesan terkirim.');
})->name('contact.store');

/* ---------- Halaman publik Program Sorotan ---------- */
Route::get('/program/{program:slug}', [SpotlightPublicController::class, 'program'])->name('spotlight.program');
Route::get('/program/{program:slug}/{item:slug}', [SpotlightPublicController::class, 'item'])->name('spotlight.item');

/* ---------- Admin ---------- */
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', AdminBeritaController::class);
    Route::resource('dosen',  DosenController::class)->only(['store', 'update', 'destroy']);
    Route::resource('tendik', TendikController::class)->only(['store', 'update', 'destroy']);

    // Program Sorotan (CRUD program) - tidak ada show
    Route::resource('spotlights', SpotlightProgramController::class)->except(['create', 'edit', 'show']);

    // ===== Items dalam Program Sorotan (PAKSA BIND BY ID) =====
    Route::get('spotlights/{program:id}/items',                          [SpotlightItemController::class, 'index'])->name('spotlights.items.index');
    Route::post('spotlights/{program:id}/items',                          [SpotlightItemController::class, 'store'])->name('spotlights.items.store');
    Route::put('spotlights/{program:id}/items/{item:id}',                [SpotlightItemController::class, 'update'])->name('spotlights.items.update');
    Route::delete('spotlights/{program:id}/items/{item:id}',                [SpotlightItemController::class, 'destroy'])->name('spotlights.items.destroy');

    // Kelola gambar item (PAKSA BIND BY ID)
    Route::put('spotlights/{program:id}/items/{item:id}/images/{image:id}', [SpotlightItemController::class, 'updateImage'])->name('spotlights.images.update');
    Route::delete('spotlights/{program:id}/items/{item:id}/images/{image:id}', [SpotlightItemController::class, 'destroyImage'])->name('spotlights.images.destroy');

    // Pesan
    Route::resource('messages', AdminContactController::class)->only(['destroy']);
    Route::post('messages/{message}/reply', [AdminContactController::class, 'reply'])->name('messages.reply');
    Route::post('messages/{message}/read',  [AdminContactController::class, 'markRead'])->name('messages.read');

    // guard link lama
    Route::get('messages', fn() => redirect('/admin#pesan'))->name('messages.index');
    Route::get('messages/{message}', fn() => redirect('/admin#pesan'))->name('messages.show');

    /* ===== HEADER SLIDER (baru) ===== */
    Route::resource('header-slides', HeaderSlideController::class)
        ->only(['store', 'update', 'destroy']);
    Route::post('header-slides/{slide}/toggle', [HeaderSlideController::class, 'toggle'])
        ->name('header-slides.toggle');
    Route::post('header-slides/reorder', [HeaderSlideController::class, 'reorder'])
        ->name('header-slides.reorder');
});

require __DIR__ . '/auth.php';

// alias dashboard breeze -> admin
Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))
    ->middleware('auth')
    ->name('dashboard');
