<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// API Welcome/Info Route
Route::get('/', function () {
    return response()->json([
        'message' => 'Laravel REST API with Performance Optimization',
        'version' => '1.0.0',
        'endpoints' => [
            'auth' => [
                'POST /api/register' => 'Register a new user',
                'POST /api/login' => 'Login and get access token',
                'POST /api/logout' => 'Logout (requires authentication)',
            ],
            'products' => [
                'GET /api/products' => 'List all products (requires authentication)',
                'POST /api/products' => 'Create a product (requires authentication)',
                'GET /api/products/{id}' => 'Get single product (requires authentication)',
                'PUT /api/products/{id}' => 'Update product (requires authentication)',
                'DELETE /api/products/{id}' => 'Delete product (requires authentication)',
            ],
        ],
        'documentation' => 'See README.md for detailed API documentation',
    ]);
});

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Product CRUD
    Route::apiResource('products', ProductController::class);
});
