<?

Schema::create('observations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
    $table->text('text');
    $table->enum('visibility', ['coordination','principal']);
    $table->timestamps();
});
