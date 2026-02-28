<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {  // generaly we return a controler
    return view('welcome');
});

Route::get('/jobs',function(){
    return 'available jobs';
})->name('jobs'); //give routes names.generating URLs in your views

Route::get('/test', function () {  
  $url=route('jobs');  // we used the named controller as url in a
  return "<a href='$url'> click here </a>";
});

Route::get('/submit', function () {  // this won't work because of middleware stuff
    return response('submited !',200);
});

Route::get('/api/users', function () {  
    // returning an array that will be converted to json 
    return [
        'name' => 'lydia', 'age'=>'19',
    ];
});
Route::redirect('/here', '/there'); 

//? php artisan routes  to show the routes + http methods

//! ROUTE PARAMETERS 

Route::get('/student/{id}', function (string $id) {  // generaly we return a controler
    return 'user nb '.$id;  
    // the id is passed from the route to the function as a param
});
// optional route parameters 
Route::get('/user/{name?}', function ($name=null) { //* notice that we've added ? 
    return $name? "salam 3alikom ".$name: 'no user specified';
}); // whereNumber

//! ANALYSE REQUEST PARTS
Route::get('/test',function (Request $rq){
    return [
        'method'=> $rq->method(),
        'url'=>$rq->url(),
        'path' => $rq->path(),
        'fullUrl' => $rq->fullUrl(),
        'ip' => $rq->ip(),
        'userAgent' => $rq->userAgent(),
    ];
});

Route::get('/responsejson',function(){
    return response()->json(['status'=>'ok','message'=> 'LMCS API ']);
});

Route::get('/download',function(){
    return response()->download(public_path('favicon.ico'));
});