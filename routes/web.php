<?php

use App\Http\Controllers\dashboard\AdminLoginController;
use App\Http\Controllers\dashboard\{AnalyticsController, UserController,OrderController,DashboardController, ProductController, SettingController};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(AdminLoginController::class)->middleware('admin.guest')->group(function () {

    Route::get('/admin/login',         'index')->name('admin.login');
    Route::post('/admin/authenticate', 'authenticate')->name('admin.authenticate');

    //Forgot-Password 
    Route::view('/user-forgot-password',       'admin.auth.user-forgot-password')->name('admin.forgotView');
    Route::post('/user-forgot-password',       'userForgotPassword')->name('admin.forgotPassword');
    Route::get('user-forgot-password/{email}', 'userResetPassword');
    Route::post('user-set-password', 'userSetPassword')->name('admin.resetPassword');

});

Route::prefix('admin')->middleware('admin.auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])->name('admin.dashboard');

    //Users
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::patch('/users/{id}/status', [UserController::class, 'updateStatus']);
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/users/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::delete('/users/{id}/delete', [UserController::class, 'destroy'])->name('user.destroy');

    //Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('/orders/{id}/order-details', [OrderController::class, 'edit'])->name('order.edit');
    Route::put('/orders/{id}/update', [OrderController::class, 'updateStatus'])->name('order.update');

    //Products
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/products/{id}/delete', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::post('/products/upload-image', [ProductController::class, 'uploadImage'])->name('product.uploadImage');
    Route::delete('/products/delete-image', [ProductController::class, 'deleteImage'])->name('product.deleteImage');

    //Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/revenue', [AnalyticsController::class, 'revenue'])->name('analytics.revenue');

    //Setting
    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::put('/profile/update',  [SettingController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password/update', [SettingController::class, 'updatePassword'])->name('password.update');

    Route::get('/logout',   [DashboardController::class,'logout'])->name('admin.logout');
});
