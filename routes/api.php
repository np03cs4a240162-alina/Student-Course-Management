<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;

Route::name('api.')->middleware('auth:sanctum')->group(function () {

    Route::apiResource('courses', CourseController::class);

    Route::apiResource('students', StudentController::class);

});