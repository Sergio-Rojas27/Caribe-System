<?php

namespace App\Http\Controllers;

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
        $proximoServicio = ((int) ceil(($nuevoKm + 1) / 5000)) * 5000;

        $vehiculo->kilometraje = $nuevoKm;
        $vehiculo->proximo_servicio_km = $proximoServicio;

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
