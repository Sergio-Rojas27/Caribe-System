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
     * Corrige todos los valores preventivos al 100% y registra una reposición en el historial de citas.
     */
    public function registrarReposicion(Request $request, Vehiculo $vehiculo): JsonResponse
    {
        abort_unless($vehiculo->user_id === $request->user()->id, 403);

        $user = $request->user();

        $vehiculo->ultimo_servicio_km = (int) $vehiculo->kilometraje;
        $vehiculo->proximo_servicio_km = (int) $vehiculo->kilometraje + 5000;

        $indicadores = $vehiculo->calcularIndicadores();
        $vehiculo->salud_general = $indicadores['salud_general'];
        $vehiculo->save();

        $nombreCompleto = trim(($user->nombre ?? '') . ' ' . ($user->apellido ?? '')) ?: $user->name;

        $cita = Cita::create([
            'codigo' => Cita::generarCodigo(),
            'user_id' => $user->id,
            'vehiculo_id' => $vehiculo->id,
            'nombre_cliente' => $nombreCompleto,
            'telefono_cliente' => $user->telefono ?: 'No registrado',
            'vehiculo_descripcion' => "{$vehiculo->modelo} ({$vehiculo->matricula})",
            'servicio' => 'Reposición Completa de Valores',
            'fecha' => now()->toDateString(),
            'turno' => 'Registro en Sistema',
            'notas' => 'Valores preventivos corregidos al 100% con odómetro en ' . number_format($vehiculo->kilometraje) . ' km.',
            'estatus' => 'Reposición',
        ]);

        return response()->json([
            'message' => 'Valores corregidos al 100% y reposición registrada en el historial.',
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
