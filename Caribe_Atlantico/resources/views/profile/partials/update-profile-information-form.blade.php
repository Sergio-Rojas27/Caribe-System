<section>
    <header class="mb-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-8 h-8 rounded-xl bg-red-500/15 text-caribe-red flex items-center justify-center text-sm font-bold border border-red-500/30">👤</span>
            <h2 class="text-base font-black text-slate-900 dark:text-white">
                Información Personal
            </h2>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400">
            Actualiza los datos de tu cuenta de conductor y tu dirección de correo de contacto.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        {{-- Fila 1: Nombre + Apellido --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="nombre" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Nombre
                </label>
                <input id="nombre" name="nombre" type="text"
                       class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors"
                       value="{{ old('nombre', $user->nombre) }}" required autofocus autocomplete="given-name" />
                <x-input-error class="mt-1 text-xs" :messages="$errors->get('nombre')" />
            </div>
            <div>
                <label for="apellido" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Apellido
                </label>
                <input id="apellido" name="apellido" type="text"
                       class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors"
                       value="{{ old('apellido', $user->apellido) }}" required autocomplete="family-name" />
                <x-input-error class="mt-1 text-xs" :messages="$errors->get('apellido')" />
            </div>
        </div>

        {{-- Fila 2: Cédula + Teléfono --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="cedula" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Cédula
                </label>
                <input id="cedula" name="cedula" type="text"
                       class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors"
                       value="{{ old('cedula', $user->cedula) }}" required autocomplete="off" placeholder="V-28123456" />
                <x-input-error class="mt-1 text-xs" :messages="$errors->get('cedula')" />
            </div>
            <div>
                <label for="telefono" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Teléfono
                </label>
                <input id="telefono" name="telefono" type="tel"
                       class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors"
                       value="{{ old('telefono', $user->telefono) }}" required autocomplete="tel" placeholder="0412-0000000" />
                <x-input-error class="mt-1 text-xs" :messages="$errors->get('telefono')" />
            </div>
        </div>

        {{-- Modelo del Vehículo (ancho completo) --}}
        <div>
            <label for="modelo_vehiculo" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                Modelo del Vehículo
            </label>
            <input id="modelo_vehiculo" name="modelo_vehiculo" type="text"
                   class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors"
                   value="{{ old('modelo_vehiculo', $user->modelo_vehiculo) }}" required autocomplete="off" placeholder="Toyota Corolla GLi 1.8L 2020" />
            <x-input-error class="mt-1 text-xs" :messages="$errors->get('modelo_vehiculo')" />
        </div>

        {{-- Fila 3: Matrícula + Email --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="matricula" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Matrícula / Placa
                </label>
                <input id="matricula" name="matricula" type="text"
                       class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors uppercase"
                       value="{{ old('matricula', $user->matricula) }}" required autocomplete="off" placeholder="AB123CD" />
                <x-input-error class="mt-1 text-xs" :messages="$errors->get('matricula')" />
            </div>
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                    Correo Electrónico
                </label>
                <input id="email" name="email" type="email"
                       class="w-full text-xs font-semibold py-3 px-4 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white rounded-xl focus:border-caribe-blueAtlantic focus:ring-1 focus:ring-caribe-blueAtlantic outline-none transition-colors"
                       value="{{ old('email', $user->email) }}" required autocomplete="username" />
                <x-input-error class="mt-1 text-xs" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-3 p-3 bg-amber-50 dark:bg-amber-950/60 rounded-xl border border-amber-200 dark:border-amber-500/40">
                        <p class="text-xs text-amber-800 dark:text-amber-200">
                            Tu correo no está verificado.
                            <button form="send-verification" class="underline font-bold text-amber-600 dark:text-amber-400 hover:text-caribe-red transition">
                                Reenviar correo de verificación.
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-1 font-semibold text-xs text-emerald-600 dark:text-emerald-400">
                                Se ha enviado un nuevo enlace de verificación a tu correo.
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-4 pt-3">
            <button type="submit" class="inline-flex items-center gap-1.5 px-6 py-3 rounded-xl bg-caribe-red hover:bg-caribe-darkRed text-white text-xs font-extrabold shadow-md shadow-caribe-red/30 transition cursor-pointer">
                <span>Guardar Cambios</span>
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" 
                   x-show="show" 
                   x-transition 
                   x-init="setTimeout(() => show = false, 3000)" 
                   class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                    ✓ Guardado correctamente.
                </p>
            @endif
        </div>
    </form>
</section>