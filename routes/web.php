<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::controller('App\Http\Controllers\Admin\Auth\AuthController')->group(function () {
        Route::get('admin/login', 'index')->name('login');
        Route::post('admin/login', 'login')->name('login');
    });
});

Route::middleware('auth')->group(function () {
    Route::controller('App\Http\Controllers\Admin\AdminController')->group(function () {
        Route::get('admin/dashboard', 'dashboard')->name('dashboard');
    });
    Route::controller('App\Http\Controllers\Admin\CustomerController')->group(function () {
        Route::get('admin/customers', 'index')->name('customers');
        Route::get('admin/customers/show', 'show')->name('getAllcustomer');
        Route::get('admin/customers/create', 'create')->name('addCustomer');
        Route::post('admin/customers/store', 'store')->name('storeCustomer');
        Route::get('admin/customers/edit/{id}', 'edit')->name('editCustomer');
        Route::post('admin/customers/update/{id}', 'update')->name('updateCustomer');
        Route::get('admin/customers/destroy/{id}', 'destroy')->name('destroyCustomer');
    });
    Route::controller('App\Http\Controllers\Admin\ProductController')->group(function () {
        Route::get('admin/products', 'index')->name('products');
        Route::get('admin/products/show', 'show')->name('getAllproducts');
        Route::get('admin/products/create', 'create')->name('addProduct');
        Route::post('admin/products/store', 'store')->name('storeProduct');
        Route::get('admin/products/edit/{id}', 'edit')->name('editProduct');
        Route::post('admin/products/update/{id}', 'update')->name('updateProduct');
        Route::get('admin/products/destroy/{id}', 'destroy')->name('destroyProduct');
    });
    Route::controller('App\Http\Controllers\Admin\OrderController')->group(function () {
        Route::get('admin/orders', 'index')->name('orders');
        Route::get('admin/orders/show', 'show')->name('getAllOrders');
        Route::get('admin/orders/details/{id}', 'details')->name('getOrderDetails');
        Route::get('admin/orders/generate-invoice/{id}', 'generate_invoice')->name('order.generate-invoice');
        Route::post('admin/orders/addDiscount/{id}', 'addDiscount')->name('order.addDiscount');
        Route::post('admin/orders/update-status', 'updateStatus')->name('order.update_status');
        Route::post('admin/orders/delete-items', 'deleteItem')->name('order.deleteItem');
        Route::post('admin/orders/update-quantity', 'update_quantity')->name('order.quantity.update');
    });
    Route::controller('App\Http\Controllers\Admin\ReportsController')->group(function () {
        Route::match(['GET','POST'],'admin/reports','index')->name('admin.reports');
        // Route::post('admin/reports/generate', 'reportsGenerate')->name('admin.reportsGenerate');
        Route::get('admin/reports/generate', 'reportsGenerate')->name('admin.reportsGenerate');
    });
    Route::controller('App\Http\Controllers\Admin\Auth\AuthController')->group(function () {
        Route::get('admin/logout', 'logout')->name('logout');
    });
});