<?

Schema::create('suspensions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->date('start_date');
    $table->date('end_date');
    $table->text('reason');
    $table->foreignId('issued_by')->references('id')->on('users');
});
