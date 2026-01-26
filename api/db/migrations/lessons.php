<?

Schema::create('lessons', function (Blueprint $table) {
    $table->id();
    $table->foreignId('class_discipline_id')->constrained()->cascadeOnDelete();
    $table->date('lesson_date');
    $table->text('content');
    $table->timestamps();
});
