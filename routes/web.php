<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormBuilderController;

Route::get('/form-builder', [FormBuilderController::class, 'create']);
Route::post('/form-builder/save', [FormBuilderController::class, 'store'])->name('form.save');
Route::get('/form/{slug}', [FormBuilderController::class, 'show']);

// Route::get('/form/{form?}', [FormBuildingController::class, 'loadForm'])->name('form.load');
// Route::post('/form/{form}/field', [FormBuildingController::class, 'getFormFieldHTML'])->name('form.field');
// Route::post('/form/{form}/save-field', [FormBuildingController::class, 'saveField'])->name('form.save-field');
// Route::post('/form/{form}/update-order', [FormBuildingController::class, 'updateFieldOrder'])->name('form.update-order');
// Route::post('/form/{form}/delete-field', [FormBuildingController::class, 'deleteField'])->name('form.delete-field');


// Route::post('/save-form', [FormBuildingController::class, 'saveForm'])->name('save.form');



























// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get("/user",function(){
//     // return view('welcome',["name" => "jay"]);

//     return view('welcome')->with("name","rahul");
// });


// Route::get("/post/name/kan",function(){
//     return view("post");
// })->name("he");

// Route::get("/show",[StudentController::class,'show']);
// Route::post("/create",[StudentController::class,'create'])->name('adduser');
// Route::get("/user/{id}",[StudentController::class,'getSingle']);
// Route::get("/update",[StudentController::class,'updateuser']);
// Route::view("/adduser","post");
