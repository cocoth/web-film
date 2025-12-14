<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('film_id')->constrained()->onDelete('cascade');
            $table->integer('rating'); // 1-5
            $table->timestamps();

            $table->unique(['user_id', 'film_id']); // User can only rate once per film
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
