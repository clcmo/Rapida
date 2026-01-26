<?

Schema::create('warnings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->text('reason');
    $table->foreignId('issued_by')->references('id')->on('users');
    $table->timestamp('issued_at');
});
