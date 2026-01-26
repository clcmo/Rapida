<?

Schema::create('syllabus', function (Blueprint $table) {
    $table->id();
    $table->foreignId('discipline_id')->constrained()->cascadeOnDelete();
    $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
    $table->text('description');
    $table->enum('status', ['draft','approved'])->default('draft');
    $table->foreignId('approved_by')->nullable()->references('id')->on('users');
    $table->timestamps();
});
