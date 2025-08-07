<?php

use App\Http\Controllers\crudcontroller;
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
    return view('welcome');
});

Route::get('/reg',[crudcontroller::class,'regpage']);
Route::post('/adds',[crudcontroller::class,'regadd']);
Route::get('/logpage',[crudcontroller::class,'login']);
Route::post('logadds', [crudcontroller::class, 'logadd']);
Route::get('users', [crudcontroller::class, 'usersget']);
Route::get('dele/{id}', [crudcontroller::class, 'userdele']);
Route::get('edit/{id}', [crudcontroller::class, 'editpage']);
Route::post('update/{id}',[crudcontroller::class,'upd']);


