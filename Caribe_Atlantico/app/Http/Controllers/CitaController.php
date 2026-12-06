<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Vehiculo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CitaController extends Controller
{
    /**
     * Registra una nueva cita desde el Dashboard (usuario autenticado).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vehiculo_id' => ['nullable', 'integer', 'exists:vehiculos,id'],
            'servicio' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'turno' => ['required', 'string', 'max:80'],
            'notas' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        $vehiculo = null;
        if (! empty($validated['vehiculo_id'])) {
            $vehiculo = Vehiculo::where('id', $validated['vehiculo_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();
        } else {
            $vehiculo = $user->vehiculoPrincipal()->first();
        }

        $nombreCompleto = trim(($user->nombre ?? '') . ' ' . ($user->apellido ?? '')) ?: $user->name;

        $cita = Cita::create([
            'codigo' => Cita::generarCodigo(),
            'user_id' => $user->id,
            'vehiculo_id' => $vehiculo?->id,
            'nombre_cliente' => $nombreCompleto,
            'telefono_cliente' => $user->telefono ?: 'No registrado',
            'vehiculo_descripcion' => $vehiculo ? "{$vehiculo->modelo} ({$vehiculo->matricula})" : ($user->modelo_vehiculo ?: 'Vehículo'),
            'servicio' => $validated['servicio'],
            'fecha' => $validated['fecha'],
            'turno' => $validated['turno'],
            'notas' => $validated['notas'] ?? null,
            'estatus' => 'Confirmada',
        ]);

        return response()->json([
            'message' => '¡Cita registrada con éxito en Caribe Atlántico!',
            'cita' => $this->formatCita($cita->load('vehiculo')),
        ], 201);
    }

    /**
     * Registra una cita desde la página pública de bienvenida (visitante o usuario autenticado).
     */
    public function storePublic(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'servicio' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'turno' => ['required', 'string', 'max:80'],
            'nombre_cliente' => ['required', 'string', 'max:150'],
            'telefono_cliente' => ['required', 'string', 'max:50'],
            'vehiculo_descripcion' => ['nullable', 'string', 'max:200'],
            'notas' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $vehiculo = $user?->vehiculoPrincipal()->first();

        $cita = Cita::create([
            'codigo' => Cita::generarCodigo(),
            'user_id' => $user?->id,
            'vehiculo_id' => $vehiculo?->id,
            'nombre_cliente' => $validated['nombre_cliente'],
            'telefono_cliente' => $validated['telefono_cliente'],
            'vehiculo_descripcion' => $validated['vehiculo_descripcion'] ?: ($vehiculo ? "{$vehiculo->modelo} ({$vehiculo->matricula})" : 'Por confirmar en recinto'),
            'servicio' => $validated['servicio'],
            'fecha' => $validated['fecha'],
            'turno' => $validated['turno'],
            'notas' => $validated['notas'] ?? null,
            'estatus' => 'Confirmada',
        ]);

        return response()->json([
            'message' => '¡Turno solicitado y guardado con éxito!',
            'cita' => $this->formatCita($cita),
        ], 201);
    }

    /**
     * Cancela una cita del usuario autenticado.
     */
    public function cancelar(Request $request, Cita $cita): JsonResponse
    {
        abort_unless($cita->user_id === $request->user()->id, 403);

        $cita->estatus = 'Cancelada';
        $cita->save();

        return response()->json([
            'message' => 'Cita cancelada correctamente.',
            'cita' => $this->formatCita($cita->load('vehiculo')),
        ]);
    }

    private function formatCita(Cita $cita): array
    {
        return [
            'id' => $cita->id,
            'codigo' => $cita->codigo,
            'servicio' => $cita->servicio,
            'fecha' => $cita->fecha?->format('Y-m-d'),
            'fecha_legible' => $cita->fecha?->locale('es')->translatedFormat('d/m/Y'),
            'fecha_corta' => $cita->fecha?->locale('es')->translatedFormat('D, d M'),
            'turno' => $cita->turno,
            'vehiculo_descripcion' => $cita->vehiculo_descripcion,
            'nombre_cliente' => $cita->nombre_cliente,
            'telefono_cliente' => $cita->telefono_cliente,
            'notas' => $cita->notas,
            'estatus' => $cita->estatus,
        ];
    }
}
