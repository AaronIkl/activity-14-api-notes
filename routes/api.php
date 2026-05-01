<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('notes', 'NoteController@index');
Route::post('notes', 'NoteController@store');
Route::get('notes/{id}', 'NoteController@show');
Route::put('notes/{id}', 'NoteController@update');
Route::delete('notes/{id}', 'NoteController@destroy');