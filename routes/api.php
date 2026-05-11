<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoApiController;

Route::apiResource('todoapis', TodoApiController::class);