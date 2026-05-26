<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Routes for pages
Route::get('/about', function () {
    return response()->json(['page' => 'about', 'content' => 'About us page']);
});

Route::get('/blog', function () {
    return response()->json(['page' => 'blog', 'content' => 'Blog page']);
});

Route::get('/cart', function () {
    return response()->json(['page' => 'cart', 'content' => 'Shopping cart']);
});

Route::get('/contact', function () {
    return response()->json(['page' => 'contact', 'content' => 'Contact us']);
});

Route::get('/shop', function () {
    return response()->json(['page' => 'shop', 'content' => 'Shop page']);
});

Route::get('/sproduct', function () {
    return response()->json(['page' => 'sproduct', 'content' => 'Single product']);
});

Route::get('/welcome', function () {
    return response()->json(['page' => 'welcome', 'content' => 'Welcome page']);
});
