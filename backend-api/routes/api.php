<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{AuthController, StudentController, GradeController};

Route::prefix('v1')->group(function(){
    Route::post('auth/register',[AuthController::class,'register']);
    Route::post('auth/login',[AuthController::class,'login']);

    Route::middleware('auth:sanctum')->group(function(){
        Route::get('auth/me',[AuthController::class,'me']);
        Route::post('auth/logout',[AuthController::class,'logout']);

        Route::apiResource('students', StudentController::class);

        Route::get('students/{studentId}/grades',[GradeController::class,'byStudent']);
        Route::post('grades', [GradeController::class,'store'])->middleware('role:teacher,coordinator,director');
        Route::put('grades/{id}', [GradeController::class,'update'])->middleware('role:teacher,coordinator,director');
        Route::delete('grades/{id}', [GradeController::class,'destroy'])->middleware('role:coordinator,director');
    });
});
