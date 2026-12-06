<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Muestra el panel de monitoreo vehicular con datos reales de BD.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $vehiculo = $user->vehiculoPrincipal()->first();

        if (! $vehiculo) {
            $vehiculo = Vehiculo::create([
                'user_id' => $user->id,
                'modelo' => $user->modelo_vehiculo ?: 'Vehículo Principal',
                'matricula' => strtoupper($user->matricula ?: 'SIN-PLACA'),
                'anio' => 2020,
                'kilometraje' => 0,
                'ultimo_servicio_km' => 0,
                'proximo_servicio_km' => 5000,
                'salud_general' => 100,
            ]);
        }

        $vehiculos = $user->vehiculos()->get();
        $citas = $user->citas()->with('vehiculo')->get();
        $proximaCita = $user->citas()
            ->whereIn('estatus', ['Confirmada', 'En Taller'])
            ->whereDate('fecha', '>=', now()->toDateString())
            ->orderBy('fecha')
            ->first();

        $indicadores = $vehiculo->calcularIndicadores();

        return view('dashboard', [
            'user' => $user,
            'vehiculo' => $vehiculo,
            'vehiculos' => $vehiculos,
            'citas' => $citas,
            'proximaCita' => $proximaCita,
            'indicadores' => $indicadores,
        ]);
    }
}
