<?php

use App\Http\Controllers\CpuController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RamController;
use App\Http\Controllers\StorageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomertypeController;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSpecificationController;

use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\InvoiceController;

use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/


Route::get('/health', function () {

    return response()->json([
        'status' => true,
        'message' => 'API Running Successfully'
    ]);

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {

    Route::post('/register', [
        AuthController::class,
        'register'
    ]);

    Route::post('/login', [
        AuthController::class,
        'login'
    ]);

});


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    Route::post('/auth/logout', [
        AuthController::class,
        'logout'
    ]);


    // =========================================================
    // PROFILE
    // =========================================================

    Route::get('/profile', [
        ProfileController::class,
        'show'
    ]);

    Route::put('/profile', [
        ProfileController::class,
        'update'
    ]);

    Route::put('/profile/password', [
        ProfileController::class,
        'changePassword'
    ]);
    Route::post(
        '/profile/image',
        [ProfileController::class, 'updateImage']
    );
    //Invoice Payment
    Route::post('/invoices/{invoice}/payment/qr', [PaymentController::class, 'createPayment']);
    Route::get('/invoices/{invoice}/payment/status', [PaymentController::class, 'paymentStatus']);
    Route::post('/invoices/{invoice}/payment/confirm', [PaymentController::class, 'confirmPayment']);

    /*
    |--------------------------------------------------------------------------
    | ADMIN + CASHIER
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,cashier')->group(function () {


        /*
        |--------------------------------------------------------------------------
        | CASHIER DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/cashier/dashboard',
            [DashboardController::class, 'cashierDashboard']
        );
        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */
        Route::apiResource(
            'products',
            ProductController::class
        )->only([
            'index',
            'show'
        ]);
        Route::apiResource(
            'product-specifications',
            ProductSpecificationController::class
        )->only([
            'index',
            'show'
        ]);

        
       Route::apiResource(
            'customer-types',
            CustomertypeController::class
        )->only([
            'index'
        ]);

        /*
        |--------------------------------------------------------------------------
        | CUSTOMERS
        |--------------------------------------------------------------------------
        */
         Route::apiResource('customers', CustomerController::class)
        ->only(['index', 'show', 'store']);

        /*
        |--------------------------------------------------------------------------
        | INVOICES
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'invoices',
            InvoiceController::class
        )->only([
            'index',
            'show',
            'store',
            'update'
        ]);
        Route::get(
            'invoices/{invoice}/payment-status',
            [InvoiceController::class, 'paymentStatus']
        );
    });


    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {


        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/admin/dashboard',
            [DashboardController::class, 'adminDashboard']
        );

        Route::get(
            '/admin/notifications',
            [NotificationController::class, 'notifications']
        );
        Route::patch(
        '/admin/notifications/{id}/read',
        [NotificationController::class, 'markAsRead']
        );


        Route::patch(
            '/admin/notifications/read-all',
            [NotificationController::class, 'markAllAsRead']
        );

        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'users',
            UserController::class
        );


        /*
        |--------------------------------------------------------------------------
        | BRANDS
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'brands',
            BrandController::class
        );


        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'categories',
            CategoryController::class
        );


        /*
        |--------------------------------------------------------------------------
        | CUSTOMER TYPES
        |--------------------------------------------------------------------------
        */

       Route::apiResource(
            'customer-types',
            CustomertypeController::class
        )->only([
            'show',
            'store',
            'update',
            'destroy'
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPPLIERS
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'suppliers',
            SupplierController::class
        );


        /*
        |--------------------------------------------------------------------------
        | CUSTOMERS
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'customers',
            CustomerController::class
        )->only([
            'update',
            'destroy'
        ]);

        Route::apiResource('cpus', CpuController::class);

        Route::apiResource('rams', RamController::class);

        Route::apiResource('storages', StorageController::class);




        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'products',
            ProductController::class
        )->only([
            'store',
            'update',
            'destroy'
        ]);

        /*
        |--------------------------------------------------------------------------
        | PRODUCT SPECIFICATIONS
        |--------------------------------------------------------------------------
        */


        Route::apiResource(
            'product-specifications',
            ProductSpecificationController::class
        )->only([
            'store',
            'update',
            'destroy'
        ]);


        /*
        |--------------------------------------------------------------------------
        | PURCHASES
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'purchases',
            PurchaseController::class
        );


        /*
        |--------------------------------------------------------------------------
        | INVOICES
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'invoices',
            InvoiceController::class
        )->only([
            'destroy'
        ]);


        /*
        |--------------------------------------------------------------------------
        | REPORTS
        |--------------------------------------------------------------------------
        */

        Route::prefix('reports')->group(function () {

            Route::get('/sales', [ReportController::class, 'sales']);
            Route::get('/purchases', [ReportController::class, 'purchases']);
            Route::get('/inventory', [ReportController::class, 'inventory']);
            Route::get('/profit', [ReportController::class, 'profit']);

            Route::get('/low-stock', [ReportController::class, 'lowStock']);
            Route::get('/out-of-stock', [ReportController::class, 'outOfStock']);

            Route::get('/top-selling', [ReportController::class, 'topSelling']);

            Route::get('/daily-sales', [ReportController::class, 'dailySales']);
            Route::get('/monthly-sales', [ReportController::class, 'monthlySales']);
            Route::get('/sales-trend', [ReportController::class, 'salesTrend']);

            Route::get('/customer-purchases', [ReportController::class, 'customerPurchases']);
            Route::get('/customer-loyalty', [ReportController::class, 'customerLoyalty']);

            Route::get('/supplier-purchases', [ReportController::class, 'supplierPurchases']);

            Route::get('/cashier-performance', [ReportController::class, 'cashierPerformance']);

            Route::get('/discounts', [ReportController::class, 'discounts']);

            Route::get('/inventory-valuation', [ReportController::class, 'inventoryValuation']);
            Route::get('/inventory-summary', [ReportController::class, 'inventorySummary']);
        });

        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOGS
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/activity-logs/statistics',
            [ActivityLogController::class, 'statistics']
        );

        Route::get(
            '/activity-logs',
            [ActivityLogController::class, 'index']
        );
        Route::get(
            '/activity-logs/{id}',
            [ActivityLogController::class, 'show']
        );

    });

});