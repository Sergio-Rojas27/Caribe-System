<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre'          => ['required', 'string', 'max:100'],
            'apellido'        => ['required', 'string', 'max:100'],
            'cedula'          => ['required', 'string', 'max:30', 'unique:users,cedula'],
            'telefono'        => ['required', 'string', 'max:50'],
            'modelo_vehiculo' => ['required', 'string', 'max:150'],
            'matricula'       => ['required', 'string', 'max:30'],
            'email'           => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'        => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'nombre'          => $request->nombre,
            'apellido'        => $request->apellido,
            'name'            => $request->nombre . ' ' . $request->apellido,
            'cedula'          => $request->cedula,
            'telefono'        => $request->telefono,
            'modelo_vehiculo' => $request->modelo_vehiculo,
            'matricula'       => strtoupper($request->matricula),
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
        ]);

        Vehiculo::create([
            'user_id'             => $user->id,
            'modelo'              => $request->modelo_vehiculo,
            'matricula'           => strtoupper($request->matricula),
            'kilometraje'         => 0,
            'ultimo_servicio_km'  => 0,
            'proximo_servicio_km' => 5000,
            'salud_general'       => 100,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
