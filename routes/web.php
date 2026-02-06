<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::livewire('/', 'pages::dashboard.index')->name('dashboard.index');

Route::prefix('posts')->name('posts.')->group(function () {
    Route::livewire('/', 'pages::posts.index')->name('index');
    Route::livewire('/create', 'pages::posts.create')->name('create');
    Route::livewire('/edit/{id}', 'pages::posts.edit')->name('edit');
});
