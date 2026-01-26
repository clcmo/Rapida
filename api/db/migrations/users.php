<?

Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role', [
        'student',
        'responsible',
        'teacher',
        'coordinator',
        'principal'
    ]);
    $table->boolean('active')->default(true);
    $table->timestamps();
});
