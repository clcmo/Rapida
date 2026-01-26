<?php

Schema::create('teachers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('academic_degree')->nullable();
    $table->timestamps();
});
