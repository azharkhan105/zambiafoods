<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('login', [AuthController::class, 'login']);

// Route::group(['middleware' => ['jwt.role:customer', 'jwt.auth'], 'prefix' => 'customer'], function ($router) {
Route::group(['prefix' => 'customer'], function ($router) {
	Route::get('/profile', [AuthController::class, 'profile']);

	Route::post('/order-place', [OrderController::class, 'order_place']);
	Route::get('/orders', [OrderController::class, 'index']);
	Route::get('/orders/details/{id}', [OrderController::class, 'show']);	

});

Route::get('/product/list', [ProductController::class, 'index']);	
Route::get('/product/details/{id}', [ProductController::class, 'show']);	