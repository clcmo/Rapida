<?

Schema::create('students', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('registration_number')->unique();
    $table->date('birth_date');
    $table->timestamps();
});
