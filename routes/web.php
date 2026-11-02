<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

foreach (config('anemia.pages') as $slug => $page) {
    Route::get('/'.$slug, fn () => view('pages.article', ['page' => $page]))->name($page['route']);
}
