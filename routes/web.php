<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{slug}', [HomeController::class, 'showCategory'])->name('category.show');
Route::get('/post/{slug}', [HomeController::class, 'showPost'])->name('post.show');
Route::get('/search', [HomeController::class, 'search'])->name('search');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});


Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');
Route::get('/profile', [App\Http\Controllers\HomeController::class, 'profile'])->name('profile')->middleware('auth');
Route::delete('/profile/delete', [App\Http\Controllers\HomeController::class, 'deleteAccount'])
    ->name('profile.delete')
    ->middleware('auth');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
 
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
 
    Route::resource('posts', PostController::class);
    

    Route::resource('categories', CategoryController::class);
});
