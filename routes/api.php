<?php

use App\Http\Controllers\ErrorLogController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return response()->json([
        'data' => User::all(),
    ]);
});


Route::post('report', [ErrorLogController::class, 'store']);


// Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
//     // Error log routes
//     Route::apiResource('errors', ErrorLogController::class);
//     Route::get('errors/stats', [ErrorLogController::class, 'stats']);

//     // You might want to add this for convenience
//     Route::get('/user', function (Request $request) {
//         return $request->user();
//     });
// });
