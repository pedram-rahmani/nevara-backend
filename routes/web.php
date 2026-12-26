<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'name' => 'NEVARA',
    'status' => 'ok',
]));
