<?

Schema::create('class_discipline', function (Blueprint $table) {
    $table->id();
    $table->foreignId('class_group_id')->constrained()->cascadeOnDelete();
    $table->foreignId('discipline_id')->constrained()->cascadeOnDelete();
    $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
    $table->timestamps();
});
