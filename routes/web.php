<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['status' => true, 'message' => 'API is running']);
});

Route::get('/api/docs', function () {
    return view('swagger');
});
