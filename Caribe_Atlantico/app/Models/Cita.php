<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'codigo',
        'user_id',
        'vehiculo_id',
        'nombre_cliente',
        'telefono_cliente',
        'vehiculo_descripcion',
        'servicio',
        'fecha',
        'turno',
        'notas',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    /**
     * Persona registrada que solicitó la cita (si aplica).
     */
    public function persona(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Vehículo asociado a la cita (si aplica).
     */
    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }

    /**
     * Genera un código único legible para la cita.
     */
    public static function generarCodigo(): string
    {
        do {
            $codigo = 'CITA-' . date('Y') . '-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        } while (self::where('codigo', $codigo)->exists());

        return $codigo;
    }
}
