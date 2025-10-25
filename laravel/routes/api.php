<?php

use App\Http\Controllers\Api\AttributeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\BulkActionController;
use App\Http\Controllers\Api\CatalogueController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\ExampleController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductLabelController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'api'], function () {

    Route::middleware(['auth:api'])->group(function () {

        // Auth Routes
        Route::group([
            'prefix' => 'auth',
            'controller' => AuthController::class,
        ], function () {
            Route::post('logout', 'logout');
            Route::post('refresh-token', 'refreshToken');
            Route::get('me', 'me');
        });

        Route::group(
            [
                'prefix' => 'users',
                'controller' => UserController::class
            ],
            function () {
                Route::get('/', 'index');
            }
        );

        Route::group(
            [
                'prefix' => 'media',
                'controller' => MediaController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::post('upload', 'upload');
                Route::delete('destroy', 'destroy');
            }
        );

        Route::group(
            [
                'prefix' => 'bulk',
                'controller' => BulkActionController::class
            ],
            function () {
                Route::post('delete', 'bulkDelete');
                Route::post('archived', 'bulkArchive');
                Route::post('published', 'bulkPublish');
            }
        );

        Route::group(
            [
                'prefix' => 'catalogues',
                'controller' => CatalogueController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::get('/list', 'listTree');
                Route::post('/', 'store');
                Route::get('get-tree-data', 'getTreeData');
                Route::get('{id}', 'show');
                Route::put('{id}', 'update');
            }
        );

        Route::group(
            [
                'prefix' => 'brands',
                'controller' => BrandController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::post('/', 'store');
                Route::get('{id}', 'show');
                Route::put('{brand}', 'update');
                Route::delete('{id}', 'destroy');
            }
        );

        Route::group(
            [
                'prefix' => 'attributes',
                'controller' => AttributeController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::post('/', 'store');
                Route::get('{attribute}', 'show');
                Route::put('{attribute}', 'update');
                Route::delete('{attribute}', 'destroy');
            }
        );

        Route::group(
            [
                'prefix' => 'product-collections',
                'controller' => CollectionController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::get('list', 'list');
                Route::post('/', 'store');
                Route::get('{collection}', 'show');
                Route::put('{collection}', 'update');
                Route::delete('{collection}', 'destroy');
            }
        );

        Route::group(
            [
                'prefix' => 'product-labels',
                'controller' => ProductLabelController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::post('/', 'store');
                Route::get('{label}', 'show');
                Route::put('{label}', 'update');
                Route::delete('{label}', 'destroy');
            }
        );

        Route::group(
            [
                'prefix' => 'discounts',
                'controller' => DiscountController::class
            ],
            function () {
                Route::get('/', 'index');
                Route::post('/', 'store');
                Route::get('{discount}', 'show');
                Route::put('{discount}', 'update');
                Route::delete('{discount}', 'destroy');
            }
        );

        Route::prefix('products')
            ->controller(ProductController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::get('search', 'search');
                Route::post('/', 'store');
                Route::get('/{product}', 'show');
                Route::get('{product}', 'show');
                Route::put('{product}', 'update');
            });

        Route::prefix('tags')->controller(TagController::class)
            ->group(function () {
                Route::get('/', 'index');
            });
    });


    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);
});


// Route::group([
//     'middleware' => 'api',
//     'prefix' => 'auth'
// ], function ($router) {
//     Route::post('/register', [AuthController::class, 'register'])->name('register');
//     Route::post('/login', [AuthController::class, 'login'])->name('login');
//     Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api')->name('logout');
//     Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api')->name('refresh');
//     Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api')->name('me');
// });
