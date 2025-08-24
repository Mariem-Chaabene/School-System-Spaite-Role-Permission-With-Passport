<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\UserController;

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

Route::post("register","UserController@register");
Route::post("login","UserController@login");
Route::post("add/role","RolesController@add");
Route::post("add/permission","PermissionsController@add");

Route::post("assign/{permission}/to/{role}","RolesController@assign");
// Assign Direct  permission to a user 'model_has_permissions'
Route::post("assign-permission/{permission}/to-user/{user}","UserController@assignPermission");

// Assign Role to a user 'model_has_roles'
Route::post("assign-role/{role}/to-user/{user}","UserController@assignRole");

//middleware = garde de sécurité ou intermédiaire  vérifie que la requête contient un token valide dans l’en-tête Authorization: Bearer <token>.
Route::post('add/grade', [UserController::class, 'addGrade'])->middleware('auth:api');


Route::post('answer/question', [UserController::class, 'answer'])->middleware('auth:api');

