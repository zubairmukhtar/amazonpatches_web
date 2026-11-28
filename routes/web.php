<?php

use App\BlogCategory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PayPalController;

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

Route::get('/our-company', function () {
    return view('our_company');
})->name('our_company');

Route::get('sample-box', function () {
    return view('sample-box');
})->name('sample_box');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/custom-patches', [ProductController::class, 'index'])->name('product');
Route::get('/custom-patches-detial/{seo_tags}', [ProductController::class, 'detail'])->name('product.detail');
Route::get('/resource', [ResourceController::class, 'index'])->name('resource');
Route::get('/resource-detail/{id}', [ResourceController::class, 'detail'])->name('resource.detail');

Route::get('transaction', [PayPalController::class, 'createTransaction'])->name('createTransaction');
Route::post('process-transaction', [PayPalController::class, 'processTransaction'])->name('processTransaction');
Route::get('success-transaction/{order_id}', [PayPalController::class, 'successTransaction'])->name('successTransaction');
Route::get('cancel-transaction/{order_id}', [PayPalController::class, 'cancelTransaction'])->name('cancelTransaction');

Route::get('contact_us', [ContactController::class, 'index'])->name('contact_us');
Route::post('contact_us/store', [ContactController::class, 'store'])->name('contact_us.store');

// Routes that don't require authentication
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('order/store', [OrderController::class, 'patchesOrderStore'])->name('store');

// Grouping routes that require authentication
Route::middleware(['auth'])->group(function () {

    Route::get('orders', [OrderController::class, 'index'])->name('orders');
    Route::get('order/show/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::get('download/{id}',[OrderController::class,'download'])->name('download.patch');
    Route::post('user-profile-update', [LoginController::class, 'updateUserProfile'])->name('update.user.profile');
    Route::get('account-setting', [LoginController::class, 'accountSetting'])->name('account.setting');

    Route::post('/user/update-password', [LoginController::class, 'updatePassword'])->name('user.update_password');
    Route::get('change-password', [LoginController::class, 'changePassord'])->name('change.password');

    Route::get('user-profile', [LoginController::class, 'userProfile'])->name('user.profile');

    Route::get('user-address', [LoginController::class, 'userAddress'])->name('user.address');
    Route::post('user-update-address', [LoginController::class, 'userUpdateAddress'])->name('user.update.address');
    
    
   Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});


Route::get('blogs', [BlogController::class, 'index'])->name('blog');
Route::get('blog-detail/{slug}', [BlogController::class, 'detail'])->name('blog.detail');
