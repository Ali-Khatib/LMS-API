<?php

use Illuminate\Support\Facades\Route;  #mports Laravel's Route facade, which gives us access to the router.

Route::get('/', function () {   #Registers a route that responds to an HTTP GET request at /.
    return view('welcome');     #Returns the welcome page
});

Route::get('/hello', function () {
    
    return response()->json([

        'message'=>'Hello World',
        'status'=>'ok'

    ]);

});