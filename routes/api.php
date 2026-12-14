<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BottleController;

Route::apiResource('pudeles', BottleController::class)->only(['index', 'show']);