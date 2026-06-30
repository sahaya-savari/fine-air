<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DashboardController;
use App\Models\Products;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Only status = 0 (active) products on the landing page
    $featuredProducts = Products::active()
        ->latest()
        ->take(8)
        ->get();

    // Latest published blog posts for the landing page
    $latestBlogs = \App\Models\Blog::published()
        ->orderBy('published_at', 'desc')
        ->take(6)
        ->get();

    return view('welcome', compact('featuredProducts', 'latestBlogs'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ── PUBLIC routes — status = 0 products only ──────────────────────────────
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductsController::class, 'show'])
    ->name('products.show')
    ->where('product', '[0-9]+');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{category}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// ── AUTH-PROTECTED routes ─────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products CRUD (create/edit/soft-delete protected)
    Route::resource('products', ProductsController::class)->except(['index', 'show']);

    // Trash: view soft-deleted (status=1), restore, or permanently delete
    Route::patch('/products/{product}/restore', [ProductsController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{product}/force-delete', [ProductsController::class, 'forceDelete'])->name('products.forceDelete');

    // Admin Blog Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/blogs', [BlogController::class, 'adminIndex'])->name('blogs.index');
        Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
        Route::get('/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
        Route::delete('/blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    });
});

require __DIR__.'/auth.php';
