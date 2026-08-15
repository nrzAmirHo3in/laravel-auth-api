<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
        return response()->json([
        'message' => 'Blog Management API',
        'status' => 'ok',
    ]);
});
