<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    // Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    // Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    // Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    // Route::put('/product/{product}/update', [ProductController::class, 'update'])->name('product.update');
    // Route::delete('/product/{product}/destroy', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::resource('product', ProductController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');

Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');



Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard'); //navigate to create project name to dashboard

Route::resource('product', ProductController::class); // project name id come to foriegn key

Route::get('/product/duplicates/{nic}', [ProductController::class, 'showNicDuplicates'])->name('product.nic-duplicates');
});

Route::get('/product/{product}/download', [ProductController::class, 'download'])->name('product.download');

Route::get('/product/{product}/download-all-duplicates', [ProductController::class, 'downloadAllDuplicates'])->name('product.download-all-duplicates');

Route::get('/product/{product}/download-highlighted', [ProductController::class, 'downloadHighlighted'])
    ->name('product.download-highlighted');

require __DIR__.'/auth.php';
