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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('vehiculo_id')->nullable()->constrained('vehiculos')->nullOnDelete();
            $table->string('nombre_cliente', 150);
            $table->string('telefono_cliente', 50);
            $table->string('vehiculo_descripcion', 200)->nullable();
            $table->string('servicio', 150);
            $table->date('fecha');
            $table->string('turno', 80);
            $table->text('notas')->nullable();
            $table->string('estatus', 30)->default('Confirmada');
            $table->timestamps();

            $table->index(['fecha', 'turno']);
            $table->index(['user_id', 'estatus']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
