<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'user']);
    Route::get('/logout', [UserController::class, 'logout']);
});
Route::get('/users', [UserController::class, 'users']);
Route::post('/editrole/{id}', [UserController::class, 'editrole']);
//product controller ---------------------------------------------------
Route::post('/addproduct', [ProductController::class, 'addproduct']);
Route::get('/showproducts', [ProductController::class, 'showproducts']);
Route::get('/showproduct/{id}', [ProductController::class, 'showproduct']);
Route::get('/deleteproduct/{id}', [ProductController::class, 'deleteproduct']);
Route::put('/updateproduct/{id}', [ProductController::class, 'updateproduct']);
//order controller -------------------------------------------------------
Route::post('/confirmorder', [OrderController::class, 'confirmorder']);
Route::get('/showodrers', [OrderController::class, 'showodrers']);
Route::post('/updateorder/{id}', [OrderController::class, 'updateorder']);
Route::post('/sendmail', [OrderController::class, 'sendmail']);
Route::get('/deleteorder/{id}', [OrderController::class, 'deleteorder']);
Route::get('/showorder/{email}', [OrderController::class, 'showorder']);
