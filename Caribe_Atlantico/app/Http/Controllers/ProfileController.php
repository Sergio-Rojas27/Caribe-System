<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        // Auto-compose the legacy `name` field from nombre + apellido
        $request->user()->name = $request->nombre . ' ' . $request->apellido;

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Sincronizar vehículo principal en tabla relacional vehiculos
        $vehiculo = $request->user()->vehiculoPrincipal()->first();
        if ($vehiculo) {
            $vehiculo->update([
                'modelo' => $request->modelo_vehiculo,
                'matricula' => strtoupper($request->matricula),
            ]);
        } else {
            Vehiculo::create([
                'user_id' => $request->user()->id,
                'modelo' => $request->modelo_vehiculo,
                'matricula' => strtoupper($request->matricula),
                'kilometraje' => 0,
                'ultimo_servicio_km' => 0,
                'proximo_servicio_km' => 5000,
                'salud_general' => 100,
            ]);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
