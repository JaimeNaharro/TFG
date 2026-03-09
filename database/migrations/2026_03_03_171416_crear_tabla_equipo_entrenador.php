<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipo_entrenador', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equipo_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('entrenador_id')
                  ->constrained('entrenadores')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipo_entrenador');
    }
};