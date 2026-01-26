<?
Schema::create('disciplines', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->integer('workload_hours');
    $table->timestamps();
});
