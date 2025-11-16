<?php
use App\Routes\Route; 

//----------- Static
Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index'); 

Route::get('/activitylog', 'ActivityLogController@index');

//----------- Auth
Route::get('/login', 'AuthController@index');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@logout');


/*
//----------- User Management
Route::get('/user/admin', 'UserController@index');

Route::get('/user/create', 'UserController@create');
Route::post('/user/store', 'UserController@store');

Route::get('/user/edit/{id}', 'UserController@edit');
Route::post('/user/update/{id}', 'UserController@update');

Route::get('/user/delete/{id}', 'UserController@delete');
*/

//----------- Post
Route::get('/post/create', 'PostController@create');
Route::post('/post/store', 'PostController@store');

Route::get('/post/edit/{id}', 'PostController@edit');
Route::post('/post/update/{id}', 'PostController@update');

Route::get('/post/delete/{id}', 'PostController@destroy');


//----------- Comment
Route::get('/comment/create/{post_id}', 'CommentController@create'); 
Route::post('/comment/store/{post_id}', 'CommentController@store'); 

Route::get('/comment/edit/{id}', 'CommentController@edit'); 
Route::post('/comment/update/{id}', 'CommentController@update'); 

Route::get('/comment/delete/{id}', 'CommentController@destroy');


//----------- Dispatch
Route::dispatch();