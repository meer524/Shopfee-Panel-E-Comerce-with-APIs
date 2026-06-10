<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{AuthController,UserController,ProductController,OrderController,AnalyticsController};

// Public routes — 100/min
Route::middleware('throttle:public')->group(function () {   # throttle:public is rate-limiter created in appServiceProvider

    Route::prefix('v1/auth')->group(function () {
        Route::post('/register',        [AuthController::class, 'register']);
        Route::post('/login',           [AuthController::class, 'login']);
        Route::post('/refresh-token',   [AuthController::class, 'refreshToken']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password',  [AuthController::class, 'resetPassword']);
    });

    // Product routes (public)
    Route::prefix('v1/products')->group(function () {
        Route::get('/',              [ProductController::class, 'index']);        // GET /products
        Route::get('/categories',    [ProductController::class, 'categories']);   // GET /products/categories
        Route::get('/featured',      [ProductController::class, 'featured']);     // GET /products/featured
        Route::get('/{id}',          [ProductController::class, 'show']);         // GET /products/:id
        Route::get('/{id}/reviews',  [ProductController::class, 'reviews']);      // GET /products/:id/reviews
    });
});

// Authenticated routes — 300/min
Route::middleware(['auth:api', 'throttle:authenticated'])->group(function () {  # throttle:authenticated created in appServiceProvider

    // Auth protected
    Route::prefix('v1/auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });

    // ==================
    // ✅ Users APIs 
    // ==================

    Route::controller(UserController::class)->prefix('v1/users')->middleware('auth:api')->group(function () {

        // Admin only routes
        Route::middleware('admin')->group(function () {
            Route::get('/',              'index');        // GET /users
            Route::delete('/{id}',       'destroy');      // DELETE /users/:id
            Route::patch('/{id}/status', 'updateStatus'); // PATCH /users/:id/status
            Route::get('/stats/summary', 'stats');        // GET /users/stats/summary
        });

        // Admin or own user
        Route::get('/{id}',        'show');         // GET /users/:id
        Route::put('/{id}',        'update');       // PUT /users/:id
        Route::get('/{id}/orders', 'userOrders');   // GET /users/:id/orders

    });

    // ==================
    // ✅ Products APIs 
    // ==================

    Route::controller(ProductController::class)->prefix('v1/products')->group(function () {

        // Protected routes (admin or auth)
        Route::middleware('auth:api')->group(function() {
            Route::post('/{id}/reviews',   'storeReview');      // POST /products/:id/reviews

            Route::middleware('admin')->group(function () {
                Route::post('/',            'store');           // POST /products
                Route::put('/{id}',         'update');          // PUT /products/:id
                Route::delete('/{id}',      'destroy');         // DELETE /products/:id
                Route::post('/{id}/images', 'uploadImages');    // POST /products/:id/images
            });
        });

    });

    // ==================
    // ✅ Orders APIs 
    // ==================

    Route::controller(OrderController::class)->prefix('v1/orders')->group(function () {

        // Customer routes
        Route::post('/',            'store');           // POST /orders
        Route::get('/my-orders',    'myOrders');        // GET /orders/my-orders
        Route::get('/{id}',         'show');            // GET /orders/:id
        Route::post('/{id}/cancel', 'cancel');          // POST /orders/:id/cancel

        // Admin only routes
        Route::middleware('admin')->group(function () {
            Route::get('/',                'index');            // GET /orders
            Route::patch('/{id}/status',   'updateStatus');     // PATCH /orders/:id/status
            Route::get('/stats/summary',   'statsSummary');     // GET /orders/stats/summary
            Route::get('/stats/revenue',   'statsRevenue');     // GET /orders/stats/revenue
        });
    });

    // ==================
    // ✅ Analytics APIs 
    // ==================

    Route::controller(AnalyticsController::class)->prefix('v1/analytics')->middleware(['auth:api', 'admin'])->group(function () {

        // Admin only routes
        Route::get('/dashboard',         'dashboard');         // GET /analytics/dashboard
        Route::get('/revenue',           'revenue');           // GET /analytics/revenue
        Route::get('/orders-count',      'ordersCount');       // GET /analytics/orders-count
        Route::get('/top-products',      'topProducts');       // GET /analytics/top-products
        Route::get('/users-growth',      'usersGrowth');       // GET /analytics/users-growth
        Route::get('/sales-by-category', 'salesByCategory');   // GET /analytics/sales-by-category
    });
});