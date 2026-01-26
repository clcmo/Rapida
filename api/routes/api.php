<?

Route::prefix('v1')->group(function () {

    Route::post('/login', AuthController::class);

    Route::middleware('auth:sanctum')->group(function () {

        // Aluno
        Route::get('/student/dashboard', StudentController::class);

        // Professor
        Route::apiResource('lessons', LessonController::class);
        Route::apiResource('assessments', AssessmentController::class);
        Route::apiResource('grades', GradeController::class);
        Route::apiResource('observations', ObservationController::class);

        // Coordenação
        Route::get('/coordination/observations', CoordinationController::class);

        // Direção
        Route::apiResource('class-groups', ClassGroupController::class);
        Route::apiResource('disciplines', DisciplineController::class);
        Route::apiResource('users', UserController::class);

    });
});
