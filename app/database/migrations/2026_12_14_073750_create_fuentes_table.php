<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuentes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('objectid')->unique(); // id original de la API
            $table->string('codigo', 10)->unique();        // "1016", "C028", "1905b"
            $table->string('calle');
            $table->string('foto_url')->nullable();
            $table->decimal('latitud', 10, 7)->nullable(); // null si la API no da ubicación válida
            $table->decimal('longitud', 10, 7)->nullable();
            $table->boolean('activa')->default(true);      // false si está retirada
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuentes');
    }
};
