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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nombre', 100)->nullable()->after('name');
            $table->string('apellido', 100)->nullable()->after('nombre');
            $table->string('cedula', 30)->nullable()->unique()->after('apellido');
            $table->string('telefono', 50)->nullable()->after('cedula');
            $table->string('modelo_vehiculo', 150)->nullable()->after('telefono');
            $table->string('matricula', 30)->nullable()->after('modelo_vehiculo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nombre',
                'apellido',
                'cedula',
                'telefono',
                'modelo_vehiculo',
                'matricula',
            ]);
        });
    }
};
