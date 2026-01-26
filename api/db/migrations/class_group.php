<?

Schema::create('class_groups', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->year('school_year');
    $table->string('period');
    $table->timestamps();
});
