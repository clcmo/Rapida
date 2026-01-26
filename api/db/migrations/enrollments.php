<?
Schema::create('enrollments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('class_group_id')->constrained()->cascadeOnDelete();
    $table->enum('status', ['active','transferred','closed'])->default('active');
    $table->timestamps();
});
