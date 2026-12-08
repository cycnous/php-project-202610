<?php

use App\Http\Controllers\Api\ApiProductController;
use Illuminate\Support\Facades\Route;

Route::get("product/types", [ApiProductController::class, 'types']);
Route::get("product/{typeId?}", [ApiProductController::class, 'list']);
Route::get("product/detail/{productId}", [ApiProductController::class, 'detail']);

// Route::group(["prefix" => "product"], function(){
//     Route::get("types", [ApiProductController::class, 'types']);
//     Route::get("/", [ApiProductController::class, 'list']);
//     Route::get("detail/{productId}", [ApiProductController::class, 'detail']);
// });
