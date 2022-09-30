<?php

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

Route::get('/', [
    'as' => 'docs_api_home',
    'uses' => 'App\Http\Controllers\DocsController@index'
]);

Route::get('/docs/{version?}', [
    'as' => 'docs_api_version',
    'uses' => 'App\Http\Controllers\DocsController@index'
]);

Route::get('/docs_content/{version?}', [
    'as' => 'docs_content_version',
    'uses' => 'App\Http\Controllers\DocsController@content'
]);

Route::post('/docs_login', [
    'as' => 'docs_api_login',
    'uses' => 'App\Http\Controllers\DocsController@login'
]);

Route::get('/docs_logout', [
    'as' => 'docs_api_logout',
    'uses' => 'App\Http\Controllers\DocsController@logout'
]);
