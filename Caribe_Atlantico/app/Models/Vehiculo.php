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
     * Calcula los indicadores preventivos de desgaste a partir del kilometraje actual
     * respecto al último servicio / reposición registrado.
     */
    public function calcularIndicadores(): array
    {
        $km = max(0, (int) $this->kilometraje);
        $ultimo = max(0, (int) $this->ultimo_servicio_km);
        $kmDesdeServicio = max(0, $km - $ultimo);

        $proximoAceite = $this->proximo_servicio_km > $ultimo
            ? (int) $this->proximo_servicio_km
            : ($ultimo + 5000);

        $kmRestantesAceite = max(0, $proximoAceite - $km);
        $aceiteVida = (int) max(0, min(100, round(($kmRestantesAceite / 5000) * 100)));

        $frenosRestantes = max(0, 20000 - $kmDesdeServicio);
        $frenosVida = (int) max(0, min(100, round(($frenosRestantes / 20000) * 100)));

        $alineacionRestantes = max(0, 10000 - $kmDesdeServicio);
        $alineacionVida = (int) max(0, min(100, round(($alineacionRestantes / 10000) * 100)));

        $coolantRestantes = max(0, 30000 - $kmDesdeServicio);
        $coolantVida = (int) max(0, min(100, round(($coolantRestantes / 30000) * 100)));

        $bateriaRestantes = max(0, 40000 - $kmDesdeServicio);
        $bateriaVida = (int) max(0, min(100, round(($bateriaRestantes / 40000) * 100)));

        $filtrosRestantes = max(0, 15000 - $kmDesdeServicio);
        $filtrosVida = (int) max(0, min(100, round(($filtrosRestantes / 15000) * 100)));

        $saludGeneral = (int) max(0, min(100, round(
            ($aceiteVida * 0.35) +
            ($frenosVida * 0.25) +
            ($alineacionVida * 0.20) +
            ($filtrosVida * 0.10) +
            ($coolantVida * 0.05) +
            ($bateriaVida * 0.05)
        )));

        return [
            'salud_general' => $saludGeneral,
            'proximo_aceite_km' => $proximoAceite,
            'km_restantes_aceite' => $kmRestantesAceite,
            'aceite_vida' => $aceiteVida,
            'frenos_vida' => $frenosVida,
            'frenos_restantes' => $frenosRestantes,
            'alineacion_vida' => $alineacionVida,
            'alineacion_restantes' => $alineacionRestantes,
            'coolant_vida' => $coolantVida,
            'coolant_restantes' => $coolantRestantes,
            'bateria_vida' => $bateriaVida,
            'bateria_restantes' => $bateriaRestantes,
            'filtros_vida' => $filtrosVida,
            'filtros_restantes' => $filtrosRestantes,
        ];
    }
}
