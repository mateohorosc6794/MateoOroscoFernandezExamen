<?php
use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Auth;

Route::resource('libros', LibroController::class);


Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');

// Rutas para la gestión de libros
Route::get('/admin/libros', [LibroController::class, 'index'])->name('admin.libros.index')->middleware('auth');

Route::get('/admin/libros/create', [LibroController::class, 'create'])->name('admin.libros.create')->middleware('auth');
Route::post('/admin/libros', [LibroController::class, 'store'])->name('admin.libros.store')->middleware('auth');
Route::get('/admin/libros/{id}/edit', [LibroController::class, 'edit'])->name('admin.libros.edit')->middleware('auth');
Route::put('/admin/libros/{id}', [LibroController::class, 'update'])->name('admin.libros.update')->middleware('auth');
Route::delete('/admin/libros/{id}', [LibroController::class, 'destroy'])->name('admin.libros.destroy')->middleware('auth');
Route::get('/admin/libros/{id}', [LibroController::class, 'show'])->name('admin.libros.show')->middleware('auth');