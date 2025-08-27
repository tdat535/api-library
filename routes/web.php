<?php

use App\Http\Controllers\AuthenticateController;
use App\Http\Controllers\OaiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    // return view('Welcome');
    return "hello";
});




Route::get('/oai', [OaiController::class, 'handler'])->middleware('oai');
Route::post('/oai', [OaiController::class, 'handler'])->middleware('oai');
