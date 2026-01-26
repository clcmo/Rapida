<?

Schema::create('grades', function (Blueprint $table) {
    $table->id();
    $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->decimal('score', 5, 2)->nullable();
    $table->string('mention')->nullable();
    $table->timestamps();
});
