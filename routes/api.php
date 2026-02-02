<?php
use App\Http\Controllers\AuthecationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Api\BookCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');
Route::middleware("auth:api")->group(function(){
    Route::apiResource("bookcategory", BookCategoryController::class);
});

Route::post("register", [AuthecationController::class, 'register'])->name("apiregister");
Route::post("login", [AuthecationController::class, 'login'])->name("apilogin");

          