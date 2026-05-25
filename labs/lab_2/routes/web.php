<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'success' => true,
    'message' => 'Posts Management API',
    'docs' => '/api/posts',
]));
