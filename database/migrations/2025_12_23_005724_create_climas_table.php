<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('climas', function (Blueprint $table) {
            $table->id();
            $table->string('ciudad', 100);
            $table->decimal('latitud', 10, 6);
            $table->decimal('longitud', 10, 6);
            $table->decimal('temperatura', 5, 2);
            $table->decimal('humedad', 5, 2)->nullable();
            $table->decimal('viento', 5, 2)->nullable();
            $table->integer('codigo_clima')->nullable();
            $table->string('descripcion', 200)->nullable();
            $table->timestamp('fecha_consulta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('climas');
    }
};
