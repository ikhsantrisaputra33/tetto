<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::resource('/', ReportController::class);