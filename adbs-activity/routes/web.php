<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use Illuminate\View\View;

Route::get(uri: '/', action: function (): View {
    return view(view: 'welcome');
});

Route::resource(name: 'posts', controller: PostController::class);