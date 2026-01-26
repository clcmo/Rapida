<?

Schema::create('assessments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('class_discipline_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->date('assessment_date');
    $table->decimal('weight', 5, 2);
    $table->timestamps();
});
