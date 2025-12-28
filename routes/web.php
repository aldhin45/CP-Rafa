<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\TrackVisitor;

Route::get('/', [HomeController::class, 'index'])->middleware(TrackVisitor::class);
