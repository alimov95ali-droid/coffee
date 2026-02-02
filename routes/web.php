<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\namanganController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Test;
use App\Http\Controllers\Admin\TeachersController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\TegController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/nam/lang/{lang}', function ($lang) {
    session(["lang"=>$lang]);
    return back();
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); 
Route::resource("categories", CategoryController::class);
Route::resource("tegs", TegController::class);
Route::get("/nam", [namanganController::class, "index"]);
Route::get("/nam/php", [namanganController::class, "php"]);
Route::get("/nam/list", [namanganController::class, "list"]);
Route::get("/nam/contact", [namanganController::class, "contact"]);
Route::get('/nam/article/{slug}', [namanganController::class,'article'])->name("article");
Route::post('ckeditor/image_upload', [namanganController::class, 'upload'])->name('upload');

Route::resource("posts", PostsController::class);
Route::resource("teachers", TeachersController::class);
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
