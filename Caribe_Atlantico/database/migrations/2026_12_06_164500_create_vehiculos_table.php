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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('modelo', 150);
            $table->string('matricula', 30);
            $table->unsignedSmallInteger('anio')->nullable();
            $table->string('color', 50)->nullable();
            $table->unsignedInteger('kilometraje')->default(0);
            $table->unsignedInteger('ultimo_servicio_km')->default(0);
            $table->unsignedInteger('proximo_servicio_km')->default(5000);
            $table->unsignedTinyInteger('salud_general')->default(95);
            $table->timestamps();

            $table->index(['user_id', 'matricula']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
