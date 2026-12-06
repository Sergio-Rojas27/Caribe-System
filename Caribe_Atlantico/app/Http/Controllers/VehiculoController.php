<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Vehiculo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Suma una cantidad de kilómetros al odómetro actual del vehículo y recalcula indicadores.
     */
    public function updateKilometraje(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vehiculo_id' => ['required', 'integer', 'exists:vehiculos,id'],
            'kilometros' => ['required', 'integer', 'min:1', 'max:500000'],
        ]);

        $vehiculo = Vehiculo::where('id', $validated['vehiculo_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $nuevoKm = (int) $vehiculo->kilometraje + (int) $validated['kilometros'];

        if ($vehiculo->proximo_servicio_km <= (int) $vehiculo->ultimo_servicio_km) {
            $vehiculo->proximo_servicio_km = (int) $vehiculo->ultimo_servicio_km + 5000;
        }

        $vehiculo->kilometraje = $nuevoKm;

        $indicadores = $vehiculo->calcularIndicadores();
        $vehiculo->salud_general = $indicadores['salud_general'];
        $vehiculo->save();

        return response()->json([
            'message' => 'Se sumaron +' . number_format($validated['kilometros']) . ' km. Odómetro actual: ' . number_format($nuevoKm) . ' km.',
            'vehiculo' => $vehiculo->fresh(),
            'indicadores' => $indicadores,
        ]);
    }

    /**
     * Registra una reposición selectiva (qué componentes se reponen y en qué porcentaje)
     * y la guarda como reposición en el historial de citas.
     */
    public function registrarReposicion(Request $request, Vehiculo $vehiculo): JsonResponse
    {
        abort_unless($vehiculo->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.componente' => ['required', 'string', 'in:aceite,frenos,coolant,alineacion,bateria,filtros'],
            'items.*.porcentaje' => ['required', 'integer', 'min:1', 'max:100'],
            'notas' => ['nullable', 'string', 'max:400'],
        ]);

        $user = $request->user();
        $kmActual = (int) $vehiculo->kilometraje;
        $ultimoAnterior = (int) $vehiculo->ultimo_servicio_km;
        $estado = is_array($vehiculo->componentes_estado) ? $vehiculo->componentes_estado : [];

        // Preservar la línea base actual de los componentes no seleccionados
        // antes de actualizar ultimo_servicio_km.
        foreach (array_keys(Vehiculo::COMPONENTES_CICLOS) as $claveComp) {
            if (! isset($estado[$claveComp])) {
                $estado[$claveComp] = [
                    'base_km' => $ultimoAnterior,
                    'base_pct' => 100,
                ];
            }
        }

        $resumenItems = [];
        foreach ($validated['items'] as $item) {
            $comp = $item['componente'];
            $pct = (int) $item['porcentaje'];

            $estado[$comp] = [
                'base_km' => $kmActual,
                'base_pct' => $pct,
            ];

            if ($comp === 'aceite') {
                $vehiculo->ultimo_servicio_km = $kmActual;
                $vehiculo->proximo_servicio_km = $kmActual + (int) round(($pct / 100) * Vehiculo::COMPONENTES_CICLOS['aceite']);
            }

            $nombreComp = Vehiculo::COMPONENTES_NOMBRES[$comp] ?? ucfirst($comp);
            $resumenItems[] = "{$nombreComp} ({$pct}%)";
        }

        $vehiculo->componentes_estado = $estado;
        $indicadores = $vehiculo->calcularIndicadores();
        $vehiculo->salud_general = $indicadores['salud_general'];
        $vehiculo->proximo_servicio_km = $indicadores['proximo_aceite_km'];
        $vehiculo->save();

        $nombreCompleto = trim(($user->nombre ?? '') . ' ' . ($user->apellido ?? '')) ?: $user->name;
        $detalle = implode(', ', $resumenItems);
        $servicioTitulo = mb_strimwidth('Reposición: ' . $detalle, 0, 148, '...');
        $notasCita = 'Odómetro: ' . number_format($kmActual) . ' km • ' . $detalle
            . (! empty($validated['notas']) ? ' • Nota: ' . $validated['notas'] : '');

        $cita = Cita::create([
            'codigo' => Cita::generarCodigo(),
            'user_id' => $user->id,
            'vehiculo_id' => $vehiculo->id,
            'nombre_cliente' => $nombreCompleto,
            'telefono_cliente' => $user->telefono ?: 'No registrado',
            'vehiculo_descripcion' => "{$vehiculo->modelo} ({$vehiculo->matricula})",
            'servicio' => $servicioTitulo,
            'fecha' => now()->toDateString(),
            'turno' => 'Registro en Sistema',
            'notas' => $notasCita,
            'estatus' => 'Reposición',
        ]);

        return response()->json([
            'message' => 'Reposición registrada: ' . $detalle . '.',
            'vehiculo' => $vehiculo->fresh(),
            'indicadores' => $indicadores,
            'cita' => [
                'id' => $cita->id,
                'codigo' => $cita->codigo,
                'servicio' => $cita->servicio,
                'fecha' => $cita->fecha?->format('Y-m-d'),
                'fecha_legible' => $cita->fecha?->format('d/m/Y'),
                'fecha_corta' => $cita->fecha?->locale('es')->translatedFormat('D, d M'),
                'turno' => $cita->turno,
                'vehiculo_descripcion' => $cita->vehiculo_descripcion,
                'notas' => $cita->notas,
                'estatus' => $cita->estatus,
            ],
        ]);
    }

    /**
     * Actualiza los datos generales del vehículo del usuario (modelo, matrícula, año, color).
     */
    public function update(Request $request, Vehiculo $vehiculo): JsonResponse
    {
        abort_unless($vehiculo->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'modelo' => ['required', 'string', 'max:150'],
            'matricula' => ['required', 'string', 'max:30'],
            'anio' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'color' => ['nullable', 'string', 'max:50'],
            'kilometraje' => ['nullable', 'integer', 'min:0', 'max:2000000'],
        ]);

        $vehiculo->modelo = $validated['modelo'];
        $vehiculo->matricula = strtoupper($validated['matricula']);
        $vehiculo->anio = $validated['anio'] ?? $vehiculo->anio;
        $vehiculo->color = $validated['color'] ?? $vehiculo->color;

        if (isset($validated['kilometraje'])) {
            $vehiculo->kilometraje = (int) $validated['kilometraje'];
            $vehiculo->proximo_servicio_km = ((int) ceil(($vehiculo->kilometraje + 1) / 5000)) * 5000;
        }

        $indicadores = $vehiculo->calcularIndicadores();
        $vehiculo->salud_general = $indicadores['salud_general'];
        $vehiculo->save();

        // Sincroniza también con los campos de resumen del usuario si es su vehículo principal
        $principal = $request->user()->vehiculoPrincipal()->first();
        if ($principal && $principal->id === $vehiculo->id) {
            $request->user()->update([
                'modelo_vehiculo' => $vehiculo->modelo,
                'matricula' => $vehiculo->matricula,
            ]);
        }

        return response()->json([
            'message' => 'Datos del vehículo actualizados correctamente.',
            'vehiculo' => $vehiculo->fresh(),
            'indicadores' => $indicadores,
        ]);
    }
}
