<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Laravel REST API with Performance Optimization",
 *     version="1.0.0",
 *     description="A Laravel 12 REST API demonstrating best practices with authentication, CRUD operations, and performance optimizations including eager loading, caching, and database indexing.",
 *     @OA\Contact(
 *         email="support@example.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your bearer token in the format: Bearer {token}"
 * )
 * 
 * @OA\PathItem(path="/api")
 */
abstract class Controller
{
    //
}
