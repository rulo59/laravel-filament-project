<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('cabecera')->nullable(); // Imagen de cabecera
            $table->string('titular'); // Título del post
            $table->string('slug')->unique(); // URL amigable
            $table->text('contenido'); // Contenido del post
            $table->string('facebook')->nullable(); // URL Facebook
            $table->string('twitter')->nullable(); // URL Twitter
            $table->string('instagram')->nullable(); // URL Instagram
            $table->string('linkedin')->nullable(); // URL LinkedIn
            $table->boolean('publicado')->default(false); // Estado de publicación
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
