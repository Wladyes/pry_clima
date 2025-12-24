<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ciudades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('pais', 50)->default('Ecuador');
            $table->decimal('latitud', 10, 6);
            $table->decimal('longitud', 10, 6);
            $table->timestamps();
            
            // Índice para búsquedas
            $table->index('nombre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ciudades');
    }
};
