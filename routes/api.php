<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BookReturnController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PrintQuotaRevisionController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\StockReceiptController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('role:admin_operasional');

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::middleware('role:admin_isbn,admin_operasional')->group(function (): void {
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
    });

    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{book}', [BookController::class, 'show']);
    Route::middleware('role:admin_isbn')->group(function (): void {
        Route::post('/books', [BookController::class, 'store']);
        Route::put('/books/{book}', [BookController::class, 'update']);
        Route::delete('/books/{book}', [BookController::class, 'destroy']);
    });

    Route::get('/stock-receipts', [StockReceiptController::class, 'index'])
        ->middleware('role:staf_gudang,admin_operasional');

    Route::post('/stock-receipts', [StockReceiptController::class, 'store'])
        ->middleware('role:staf_gudang');

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->middleware('role:admin_operasional,staf_gudang');

    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->middleware('role:admin_operasional');

    Route::put('/shipments/{shipment}/approve', [ShipmentController::class, 'approve'])
        ->middleware('role:admin_operasional');

    Route::put('/shipments/{shipment}/tracking', [ShipmentController::class, 'tracking'])
        ->middleware('role:staf_gudang');

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/returns', [BookReturnController::class, 'index'])
        ->middleware('role:staf_gudang,admin_operasional,manajemen');
    Route::post('/returns', [BookReturnController::class, 'store'])
        ->middleware('role:staf_gudang,admin_operasional');
    Route::put('/returns/{bookReturn}/status', [BookReturnController::class, 'updateStatus'])
        ->middleware('role:admin_operasional');

    Route::get('/print-quota-revisions', [PrintQuotaRevisionController::class, 'index'])
        ->middleware('role:admin_isbn,admin_operasional,manajemen');
    Route::post('/print-quota-revisions', [PrintQuotaRevisionController::class, 'store'])
        ->middleware('role:admin_isbn,admin_operasional');
    Route::put('/print-quota-revisions/{printQuotaRevision}/status', [PrintQuotaRevisionController::class, 'updateStatus'])
        ->middleware('role:manajemen,admin_operasional');
});
