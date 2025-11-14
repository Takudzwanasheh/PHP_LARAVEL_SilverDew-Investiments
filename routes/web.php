<?php

use App\Http\Controllers\ProjectsController;
use App\Models\Projects;
use App\Models\RequestsModel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
         $projects = Projects::all();
    return view('welcome',compact('projects'));
})->name('home');

Route::get('/services', function(){
     $projects = Projects::all();
    return view('app.ServicesView',compact('projects'));
})->name('our_projects');

Route::get('/projects', function(){
    
    return view('app.Projects');
})->name('projects.index');


Route::get('/services/{project}', function($projects){
    $projects=Projects::find($projects);
           return view('components.single_project',['project'=>$projects]);
})->name('single_item');


Route::get('/get-qoute', function() {
    $requests = RequestsModel::orderBy('created_at', 'desc')->get();
    return view('app.Messages-received', ['requests' => $requests]);
})->name('request_form');


Route::post('/get-quote', function(){

    $data=request()->validate([
        'FName'=>'required|string',
        'Email'=>'required|email',
        'Subject'=>'required|string',
        'Message'=>'required|string',
    ]);
RequestsModel::create($data);
 return redirect()->route('home');
 
})->name('submit_request');