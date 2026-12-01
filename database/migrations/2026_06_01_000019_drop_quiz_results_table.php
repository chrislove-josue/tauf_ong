<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('quiz_results');
    }

    public function down(): void
    {
        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->unsignedInteger('score');
            $table->unsignedInteger('total');
            $table->json('answers');
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }
};
