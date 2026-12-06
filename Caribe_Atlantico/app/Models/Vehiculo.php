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

    public const COMPONENTES_CICLOS = [
        'aceite' => 5000,
        'frenos' => 20000,
        'coolant' => 30000,
        'alineacion' => 10000,
        'bateria' => 40000,
        'filtros' => 15000,
    ];

    public const COMPONENTES_NOMBRES = [
        'aceite' => 'Aceite',
        'frenos' => 'Frenos',
        'coolant' => 'Coolant',
        'alineacion' => 'Alineación',
        'bateria' => 'Batería',
        'filtros' => 'Filtros',
    ];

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
        'componentes_estado',
    ];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
            'kilometraje' => 'integer',
            'ultimo_servicio_km' => 'integer',
            'proximo_servicio_km' => 'integer',
            'salud_general' => 'integer',
            'componentes_estado' => 'array',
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
     * Calcula los indicadores preventivos de desgaste por componente a partir del
     * kilometraje actual y de la última reposición registrada para cada uno.
     */
    public function calcularIndicadores(): array
    {
        $km = max(0, (int) $this->kilometraje);
        $ultimo = max(0, (int) $this->ultimo_servicio_km);
        $estadoGuardado = is_array($this->componentes_estado) ? $this->componentes_estado : [];

        $calcComponente = function (string $clave, int $ciclo) use ($km, $ultimo, $estadoGuardado): array {
            $registro = $estadoGuardado[$clave] ?? null;
            $baseKm = is_array($registro) && isset($registro['base_km']) ? (int) $registro['base_km'] : $ultimo;
            $basePct = is_array($registro) && isset($registro['base_pct']) ? (int) $registro['base_pct'] : 100;

            $kmRecorridos = max(0, $km - $baseKm);
            $desgastePct = ($kmRecorridos / $ciclo) * 100;
            $vida = (int) max(0, min(100, round($basePct - $desgastePct)));
            $restantes = (int) max(0, round(($vida / 100) * $ciclo));

            return ['vida' => $vida, 'restantes' => $restantes];
        };

        $aceite = $calcComponente('aceite', self::COMPONENTES_CICLOS['aceite']);
        $frenos = $calcComponente('frenos', self::COMPONENTES_CICLOS['frenos']);
        $coolant = $calcComponente('coolant', self::COMPONENTES_CICLOS['coolant']);
        $alineacion = $calcComponente('alineacion', self::COMPONENTES_CICLOS['alineacion']);
        $bateria = $calcComponente('bateria', self::COMPONENTES_CICLOS['bateria']);
        $filtros = $calcComponente('filtros', self::COMPONENTES_CICLOS['filtros']);

        $saludGeneral = (int) max(0, min(100, round(
            ($aceite['vida'] * 0.35) +
            ($frenos['vida'] * 0.25) +
            ($alineacion['vida'] * 0.20) +
            ($filtros['vida'] * 0.10) +
            ($coolant['vida'] * 0.05) +
            ($bateria['vida'] * 0.05)
        )));

        return [
            'salud_general' => $saludGeneral,
            'proximo_aceite_km' => $km + $aceite['restantes'],
            'km_restantes_aceite' => $aceite['restantes'],
            'aceite_vida' => $aceite['vida'],
            'frenos_vida' => $frenos['vida'],
            'frenos_restantes' => $frenos['restantes'],
            'alineacion_vida' => $alineacion['vida'],
            'alineacion_restantes' => $alineacion['restantes'],
            'coolant_vida' => $coolant['vida'],
            'coolant_restantes' => $coolant['restantes'],
            'bateria_vida' => $bateria['vida'],
            'bateria_restantes' => $bateria['restantes'],
            'filtros_vida' => $filtros['vida'],
            'filtros_restantes' => $filtros['restantes'],
        ];
    }
}
