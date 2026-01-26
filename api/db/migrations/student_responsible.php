<?
Schema::create('student_responsible', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->cascadeOnDelete();
    $table->foreignId('responsible_id')->constrained()->cascadeOnDelete();
    $table->string('relationship_type');
});
