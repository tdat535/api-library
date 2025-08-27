<?php

use App\Http\Controllers\AuthenticateController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BiblioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GmdController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OaiController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\UserController;
use App\Models\Biblio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::get('/oai', [OaiController::class, 'handler'])->middleware('oai');
Route::post('/oai', [OaiController::class, 'handler'])->middleware('oai');

Route::post('/auth/login', [AuthenticateController::class, 'login']);
Route::post('/auth/refresh', [AuthenticateController::class, 'refresh']);
Route::get('/fast-stats', [DashboardController::class, 'fastStats']);

Route::group(
    [
        'prefix' => 'book'
    ],
    function ($router) {
        Route::get('/', [ItemController::class, 'index']);
        Route::get('/getBiblio', [BiblioController::class, 'index']);
        Route::get('/getBiblioById', [BiblioController::class, 'getById']);
        Route::get('/getByBarcode', [ItemController::class, 'getByBarcode']);
        Route::get('/getByKeyword', [BiblioController::class, 'getByKeyword']);
    }
);

Route::get('/category', [GmdController::class, 'index']);


Route::group([
    'middleware' => ['jwt.verify']
], function ($router) {
    Route::group([
        // 'middleware' => 'auth',
        'prefix' => 'auth'
    ], function ($r) {
        Route::post('/register', [AuthenticateController::class, 'register']);
        Route::post('/logout', [AuthenticateController::class, 'logout']);
        Route::get('/user-profile', [AuthenticateController::class, 'userProfile']);
        Route::post('/change-pass', [AuthenticateController::class, 'changePassWord']);
    });

    Route::group([
        'prefix' => 'dashboard'
    ], function ($router) {
        Route::get('/fast-stats', [DashboardController::class, 'fastStats']);
        Route::get('/newly-added-book', [DashboardController::class, 'newlyAddedBook']);
        Route::get('/new-loaners', [DashboardController::class, 'newLoaners']);
        Route::get('/overdue-members', [DashboardController::class, 'overdueMembers']);
    });

    Route::group([
        'prefix' => 'book'
    ], function ($router) {
        // Route::get('/', [ItemController::class, 'index']);
        // Route::get('/getBiblio', [BiblioController::class, 'index']);
        // Route::get('/getBiblioById', [BiblioController::class, 'getById']);
        // Route::get('/getByBarcode', [ItemController::class, 'getByBarcode']);
        // Route::get('/getByKeyword', [BiblioController::class, 'getByKeyword']);

        Route::post('/store-biblio', [BiblioController::class, 'store']);
        Route::post('/store-items', [ItemController::class, 'store']);
        Route::post('/store-multiple', [BiblioController::class, 'storeMultiple']);

        Route::put('/lock-biblio', [BiblioController::class, 'lock']);
        Route::put('/unlock-biblio', [BiblioController::class, 'unlock']);
        Route::put('/lock-item', [ItemController::class, 'lock']);
        Route::put('/unlock-item', [ItemController::class, 'unlock']);
        Route::put('/missing', [ItemController::class, 'missing']);

        Route::put('/update-biblio', [BiblioController::class, 'update']);
        Route::put('/update-item', [ItemController::class, 'update']);
    });

    Route::group([
        'prefix' => 'member'
    ], function ($router) {
        Route::get('/', [MemberController::class, 'index']);
        Route::get('/types', [MemberController::class, 'types']);

        Route::get('/getById', [MemberController::class, 'getById']);
        Route::get('/getByKeyword', [MemberController::class, 'getByKeyword']);

        Route::post('/store', [MemberController::class, 'store']);

        Route::put('/lock', [MemberController::class, 'lock']);
        Route::put('/unlock', [MemberController::class, 'unlock']);

        Route::put('/update', [MemberController::class, 'update']);
    });

    Route::group([
        'prefix' => 'user'
    ], function ($router) {
        Route::get('/', [UserController::class, 'index']);
        Route::get('/getById', [UserController::class, 'getById']);

        Route::post('/store', [UserController::class, 'store']);
    });

    Route::group([
        'prefix' => 'category'
    ], function ($router) {
        // Route::get('/', [GmdController::class, 'index']);
        Route::get('/getById', [GmdController::class, 'getById']);

        Route::post('/store', [GmdController::class, 'store']);
    });

    Route::group([
        'prefix' => 'loan'
    ], function ($router) {
        Route::get('/', [LoanController::class, 'index']);
        Route::get('/getById', [LoanController::class, 'getById']);

        Route::post('/store', [LoanController::class, 'store']);

        Route::put('/update', [LoanController::class, 'update']);

        Route::put('/return', [LoanController::class, 'return']);
    });

    Route::group([
        'prefix' => 'location'
    ], function ($router) {
        Route::get('/', [LocationController::class, 'index']);
        Route::get('/getById', [LocationController::class, 'getById']);

        Route::post('/store', [LocationController::class, 'store']);

        Route::put('/lock', [LocationController::class, 'lock']);
        Route::put('/unlock', [LocationController::class, 'unlock']);

        Route::put('/update', [LocationController::class, 'update']);
    });

    Route::group([
        'prefix' => 'publisher'
    ], function ($router) {
        Route::get('/', [PublisherController::class, 'index']);
    });

    Route::group([
        'prefix' => 'author'
    ], function ($router) {
        Route::get('/', [AuthorController::class, 'index']);
    });

    Route::group([
        'prefix' => 'item'
    ], function ($router) {
        Route::get('/', [ItemController::class, 'index']);
        Route::get('/getByBarcode', [ItemController::class, 'getByBarcode']);
    });
});
