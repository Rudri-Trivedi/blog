<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RequestController;

use App\Http\Controllers\TestController;
use App\Http\Controllers\TableController;




// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/greeting', function () {
    return 'Hello World';
});
Route::get('/one', function () {
    return 'Hello one';
});



//redirect
Route::redirect('/greeting','/one');

Route::view('/name', 'name', ['name'=> 'Name is']);

Route::view('/person','user.person');

//Rout param
Route::get('/id/{id}', function ($id) {
    if($id % 2==0){
        return $id . ' is even.';
    }else{
        return $id . ' is odd';
    }

});

//name
Route::get('/user/profile', function () {
    return 'Hello user';
}) -> name('profile');

//
Route::get('/user/profile/{name}', function ($name) {
    // lowercase ma convert
    $firstChar = strtolower(substr($name, 0, 1));

    if (in_array($firstChar, ['a','e','i','o','u'])) {
        return "Name starts with a vowel: $name";
    } else {
        return "Name does not start with a vowel: $name";
    }
})->name('profile');


Route::get('/users', [UserController::class, 'index']);
Route::get('/users/test', [UserController::class, 'test']);
Route::resource('/test', TestController::class);
// Route::resource('/test', TestController::class)->only(['index','show']);
// Route::resource('/test', TestController::class)->except(['index','show']);

//Naming
Route::resource('users', TestController::class)->names([
    'index'   => 'user.list',
]);
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $country = $request->query('country'); // ?country=india thi read thay
    return "<h1>$country</h1>";
})->middleware(['country', 'CheckAge']);

Route::get('/invalid', function () {
    return view('/invalid');
});

// simple route.
Route::resource('/auth', TestController::class)->middleware(['checkAuth']);


Route::get('/table', [TableController::class, 'index']) ->middleware('CheckCountry');

Route::get('/alert-component', [UserController::class, 'alertComponent']);

Route::get('/alert-table', [UserController::class, 'showTable']);


Route::get('/array-helpers',[UserController::class, 'arrayHelpers']);

//coustam helper
Route::get('/custam-helpers',[UserController::class, 'custamHelpers']);

Route::view('/form', "form");
Route::post('/httpMethod',action: [RequestController::class, 'httpMethods']);

Route::get('/session-method',action: [RequestController::class, 'sessionMethod']);

Route::get('/session-method',[RequestController::class, 'sessionMethod']);

Route::get('/session-flash-method',[RequestController::class, 'sessionflashMethod']);

Route::get('/flash-method',[RequestController::class,'flashMethod']);

Route::get('/flash-data',[RequestController::class,'flashData']);