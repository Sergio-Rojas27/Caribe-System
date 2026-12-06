<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';

    protected $fillable = [
        'user_id',
        'modelo',
        'matricula',
        'anio',
        'color',
        'kilometraje',
        'ultimo_servicio_km',
        'proximo_servicio_km',
        'salud_general',
    ];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
            'kilometraje' => 'integer',
            'ultimo_servicio_km' => 'integer',
            'proximo_servicio_km' => 'integer',
            'salud_general' => 'integer',
        ];
    }

    /**
     * Dueño del vehículo.
     */
    public function dueno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Citas registradas para este vehículo.
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'vehiculo_id')->orderByDesc('fecha');
    }

    /**
     * Calcula los indicadores preventivos de desgaste a partir del kilometraje actual.
     */
    public function calcularIndicadores(): array
    {
        $km = max(0, (int) $this->kilometraje);
        $proximoAceite = $this->proximo_servicio_km > $km
            ? $this->proximo_servicio_km
            : ((int) ceil(($km + 1) / 5000)) * 5000;

        $kmRestantesAceite = max(0, $proximoAceite - $km);
        $aceiteVida = (int) max(10, min(100, round(($kmRestantesAceite / 5000) * 100)));

        $kmEnCicloFrenos = $km % 20000;
        $frenosRestantes = max(0, 20000 - $kmEnCicloFrenos);
        $frenosVida = (int) max(15, min(100, round(($frenosRestantes / 20000) * 100)));

        $kmEnCicloAlineacion = $km % 10000;
        $alineacionRestantes = max(0, 10000 - $kmEnCicloAlineacion);
        $alineacionVida = (int) max(15, min(100, round(($alineacionRestantes / 10000) * 100)));

        $saludGeneral = (int) max(40, min(100, round(($aceiteVida * 0.45) + ($frenosVida * 0.30) + ($alineacionVida * 0.25))));

        return [
            'salud_general' => $saludGeneral,
            'proximo_aceite_km' => $proximoAceite,
            'km_restantes_aceite' => $kmRestantesAceite,
            'aceite_vida' => $aceiteVida,
            'frenos_vida' => $frenosVida,
            'frenos_restantes' => $frenosRestantes,
            'alineacion_vida' => $alineacionVida,
            'alineacion_restantes' => $alineacionRestantes,
        ];
    }
}
