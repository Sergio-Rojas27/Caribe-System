<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-red-100 text-caribe-red border border-red-200 dark:bg-caribe-red/20 dark:border-caribe-red/40 dark:text-caribe-redLight text-xs font-bold uppercase tracking-wider mb-2 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-caribe-red animate-pulse"></span>
                    Panel de Monitoreo Vehicular
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                    Hola, {{ Auth::user()->name }} 👋
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1">
                    Control biométrico de tu auto, alertas preventivas y citas en Multiservicios Caribe Atlántico.
                </p>
            </div>

            <!-- Botones Rápidos -->
            <div class="flex items-center gap-3">
                <a href="#agendar-cita" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-caribe-red hover:bg-caribe-darkRed text-white text-xs font-extrabold shadow-lg shadow-caribe-red/30 transition transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Agendar Cita en Taller</span>
                </a>

                <a href="#tarjeta-vida" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border-2 border-slate-300 bg-white hover:bg-slate-50 text-slate-800 dark:bg-white/10 dark:hover:bg-white/20 dark:border-white/15 dark:text-white text-xs font-bold transition shadow-xs">
                    <svg class="w-4 h-4 text-caribe-blueAtlantic dark:text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ver Ficha</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $citasJson = $citas->map(fn ($c) => [
            'id' => $c->id,
            'codigo' => $c->codigo,
            'servicio' => $c->servicio,
            'fecha' => $c->fecha?->format('Y-m-d'),
            'fecha_legible' => $c->fecha?->format('d/m/Y'),
            'fecha_corta' => $c->fecha?->locale('es')->translatedFormat('D, d M'),
            'turno' => $c->turno,
            'vehiculo_descripcion' => $c->vehiculo_descripcion,
            'notas' => $c->notas,
            'estatus' => $c->estatus,
        ])->values();
    @endphp

    <div class="py-12" x-data="{ 
        vehiculoId: {{ $vehiculo->id }},
        vehiculoModelo: @js($vehiculo->modelo),
        vehiculoMatricula: @js($vehiculo->matricula),
        vehiculoAnio: @js($vehiculo->anio ?? 2020),
        vehiculoColor: @js($vehiculo->color ?? ''),
        editandoVehiculo: false,
        formVehiculo: {
            modelo: @js($vehiculo->modelo),
            matricula: @js($vehiculo->matricula),
            anio: @js($vehiculo->anio ?? 2020),
            color: @js($vehiculo->color ?? '')
        },
        guardandoVehiculo: false,
        mensajeVehiculo: '',
        errorVehiculo: '',

        odometro: {{ (int) $vehiculo->kilometraje }},
        ultimoServicioKm: {{ (int) $vehiculo->ultimo_servicio_km }},
        indicadores: @js($indicadores),
        nuevoKm: '',
        guardandoKm: false,
        mensajeKm: '',
        errorKm: '',

        citas: @js($citasJson),
        hoy: '{{ date('Y-m-d') }}',
        get proximaCita() {
            return this.citas.find(c => (c.estatus === 'Confirmada' || c.estatus === 'En Taller') && c.fecha >= this.hoy) || null;
        },

        citaServicio: 'Mantenimiento Preventivo Integral',
        citaFecha: '{{ date('Y-m-d', strtotime('+2 days')) }}',
        citaTurno: 'Mañana (8:00 AM - 12:00 PM)',
        citaNotas: '',
        guardandoCita: false,
        citaEnviada: false,
        ultimaCita: null,
        errorCita: '',
        guardandoReposicion: false,

        badgeColor(pct) {
            if (pct >= 75) return 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-500/20 dark:text-emerald-300 dark:border-emerald-500/40';
            if (pct >= 55) return 'bg-sky-100 text-sky-800 border-sky-300 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/40';
            if (pct >= 35) return 'bg-yellow-100 text-yellow-800 border-yellow-300 dark:bg-yellow-500/20 dark:text-yellow-300 dark:border-yellow-500/40';
            if (pct >= 15) return 'bg-orange-100 text-orange-800 border-orange-300 dark:bg-orange-500/20 dark:text-orange-300 dark:border-orange-500/40';
            return 'bg-red-100 text-red-800 border-red-300 dark:bg-red-500/20 dark:text-red-300 dark:border-red-500/40';
        },

        barColor(pct) {
            if (pct >= 75) return 'bg-emerald-500';
            if (pct >= 55) return 'bg-sky-500';
            if (pct >= 35) return 'bg-yellow-400';
            if (pct >= 15) return 'bg-orange-500';
            return 'bg-red-600';
        },

        textColor(pct) {
            if (pct >= 75) return 'text-emerald-600 dark:text-emerald-400';
            if (pct >= 55) return 'text-sky-600 dark:text-sky-400';
            if (pct >= 35) return 'text-yellow-600 dark:text-yellow-400';
            if (pct >= 15) return 'text-orange-600 dark:text-orange-400';
            return 'text-red-600 dark:text-red-400';
        },

        estadoTexto(pct) {
            if (pct >= 75) return 'Óptimo';
            if (pct >= 55) return 'Bueno';
            if (pct >= 35) return 'Moderado';
            if (pct >= 15) return 'Desgaste alto';
            return '¡Crítico!';
        },

        colorVehiculoHex(nombre) {
            const raw = (nombre || '').trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            if (!raw) return '#D32F2F';
            if (/^#[0-9a-f]{3,6}$/i.test(raw)) return raw;
            const mapa = [
                ['blanco', '#F8FAFC'], ['white', '#F8FAFC'], ['perla', '#F1F5F9'],
                ['negro', '#0F172A'], ['black', '#0F172A'],
                ['rojo', '#DC2626'], ['red', '#DC2626'],
                ['vinotinto', '#7F1D1D'], ['vino', '#7F1D1D'], ['granate', '#7F1D1D'],
                ['azul marino', '#1E3A8A'], ['azul oscuro', '#1E3A8A'], ['celeste', '#38BDF8'], ['azul', '#2563EB'], ['blue', '#2563EB'],
                ['plata', '#CBD5E1'], ['plateado', '#CBD5E1'], ['silver', '#CBD5E1'],
                ['gris oscuro', '#334155'], ['grafito', '#334155'], ['plomo', '#475569'], ['gris', '#64748B'], ['gray', '#64748B'],
                ['verde oscuro', '#14532D'], ['verde', '#16A34A'], ['green', '#16A34A'],
                ['amarillo', '#EAB308'], ['yellow', '#EAB308'],
                ['naranja', '#EA580C'], ['orange', '#EA580C'],
                ['dorado', '#D97706'], ['oro', '#D97706'], ['gold', '#D97706'],
                ['beige', '#E7D8B9'], ['arena', '#D6C39A'], ['champagne', '#E5D3B3'],
                ['marron', '#78350F'], ['cafe', '#78350F'], ['brown', '#78350F'],
                ['morado', '#7E22CE'], ['purpura', '#7E22CE'], ['turquesa', '#0D9488']
            ];
            for (const [clave, hex] of mapa) {
                if (raw.includes(clave)) return hex;
            }
            return '#D32F2F';
        },

        panelReposicion: false,
        reposicionNotas: '',
        errorReposicion: '',
        reposicionItems: [
            { key: 'aceite', label: '🛢️ Aceite Semi-Sintético', vidaKey: 'aceite_vida', seleccionado: false, porcentaje: 100 },
            { key: 'frenos', label: '🛑 Pastillas Cerámicas', vidaKey: 'frenos_vida', seleccionado: false, porcentaje: 100 },
            { key: 'coolant', label: '❄️ Coolant Orgánico', vidaKey: 'coolant_vida', seleccionado: false, porcentaje: 100 },
            { key: 'alineacion', label: '🔄 Alineación & Rotación', vidaKey: 'alineacion_vida', seleccionado: false, porcentaje: 100 },
            { key: 'bateria', label: '⚡ Batería & Alternador', vidaKey: 'bateria_vida', seleccionado: false, porcentaje: 100 },
            { key: 'filtros', label: '💨 Filtro de Aire y Cabina', vidaKey: 'filtros_vida', seleccionado: false, porcentaje: 100 },
        ],

        seleccionarTodosReposicion() {
            this.reposicionItems.forEach(i => { i.seleccionado = true; i.porcentaje = 100; });
        },

        async registrarReposicion() {
            this.errorKm = '';
            this.mensajeKm = '';
            this.errorReposicion = '';
            const seleccionados = this.reposicionItems
                .filter(i => i.seleccionado)
                .map(i => ({ componente: i.key, porcentaje: Math.min(100, Math.max(1, parseInt(i.porcentaje) || 100)) }));

            if (seleccionados.length === 0) {
                this.errorReposicion = 'Selecciona al menos un componente para reponer.';
                return;
            }

            this.guardandoReposicion = true;
            try {
                const res = await fetch('/vehiculo/' + this.vehiculoId + '/reposicion', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        items: seleccionados,
                        notas: this.reposicionNotas
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    this.errorReposicion = firstErr || data.message || 'No se pudo registrar la reposición.';
                    return;
                }
                this.ultimoServicioKm = parseInt(data.vehiculo.ultimo_servicio_km);
                this.indicadores = data.indicadores;
                if (data.cita) {
                    this.citas.unshift(data.cita);
                }
                this.reposicionItems.forEach(i => { i.seleccionado = false; i.porcentaje = 100; });
                this.reposicionNotas = '';
                this.panelReposicion = false;
                this.mensajeKm = data.message;
                setTimeout(() => this.mensajeKm = '', 5000);
            } catch (e) {
                this.errorReposicion = 'Error de conexión al registrar reposición.';
            } finally {
                this.guardandoReposicion = false;
            }
        },

        async actualizarKm() {
            this.errorKm = '';
            this.mensajeKm = '';
            const kmSumar = parseInt(this.nuevoKm);
            if (!kmSumar || kmSumar <= 0) {
                this.errorKm = 'Ingresa una cantidad de kilómetros mayor a 0 para sumar.';
                return;
            }
            this.guardandoKm = true;
            try {
                const res = await fetch('{{ route('vehiculo.kilometraje') }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        vehiculo_id: this.vehiculoId,
                        kilometros: kmSumar
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    this.errorKm = data.message || 'No se pudo actualizar el kilometraje.';
                    return;
                }
                this.odometro = parseInt(data.vehiculo.kilometraje);
                this.indicadores = data.indicadores;
                this.nuevoKm = '';
                this.mensajeKm = data.message;
                setTimeout(() => this.mensajeKm = '', 4000);
            } catch (e) {
                this.errorKm = 'Error de conexión al guardar en la base de datos.';
            } finally {
                this.guardandoKm = false;
            }
        },

        async guardarVehiculo() {
            this.errorVehiculo = '';
            this.mensajeVehiculo = '';
            this.guardandoVehiculo = true;
            try {
                const res = await fetch('/vehiculo/' + this.vehiculoId, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(this.formVehiculo)
                });
                const data = await res.json();
                if (!res.ok) {
                    this.errorVehiculo = data.message || 'Verifica los datos del vehículo.';
                    return;
                }
                this.vehiculoModelo = data.vehiculo.modelo;
                this.vehiculoMatricula = data.vehiculo.matricula;
                this.vehiculoAnio = data.vehiculo.anio || '';
                this.vehiculoColor = data.vehiculo.color || '';
                this.indicadores = data.indicadores;
                this.editandoVehiculo = false;
                this.mensajeVehiculo = data.message;
                setTimeout(() => this.mensajeVehiculo = '', 4000);
            } catch (e) {
                this.errorVehiculo = 'Error de conexión al actualizar vehículo.';
            } finally {
                this.guardandoVehiculo = false;
            }
        },

        async agendar() {
            this.errorCita = '';
            this.guardandoCita = true;
            try {
                const res = await fetch('{{ route('citas.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        vehiculo_id: this.vehiculoId,
                        servicio: this.citaServicio,
                        fecha: this.citaFecha,
                        turno: this.citaTurno,
                        notas: this.citaNotas
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : null;
                    this.errorCita = firstErr || data.message || 'No se pudo registrar la cita.';
                    return;
                }
                this.ultimaCita = data.cita;
                this.citas.unshift(data.cita);
                this.citaNotas = '';
                this.citaEnviada = true;
            } catch (e) {
                this.errorCita = 'Error de conexión al registrar la cita.';
            } finally {
                this.guardandoCita = false;
            }
        },

        async cancelarCita(id) {
            try {
                const res = await fetch('/citas/' + id + '/cancelar', {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await res.json();
                if (res.ok) {
                    const idx = this.citas.findIndex(c => c.id === id);
                    if (idx !== -1) this.citas[idx] = data.cita;
                }
            } catch (e) {}
        }
    }">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 space-y-12 sm:space-y-16">

            <!-- FILA DE MÉTRICAS / KPIS DE ALTO IMPACTO EN MODO CLARO Y OSCURO -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- KPI 1: Salud Vehicular -->
                <div class="p-6 rounded-3xl bg-white border-2 border-emerald-300/80 border-t-4 border-t-emerald-500 shadow-lg shadow-slate-200/80 dark:bg-gradient-to-br dark:from-[#0B2545] dark:to-[#07162C] dark:border-emerald-500/30 dark:shadow-none relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <div class="absolute -right-8 -top-8 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-300">Salud General</span>
                        <span class="px-2.5 py-1 rounded-full border text-xs font-black shadow-2xs transition-colors"
                              :class="badgeColor(indicadores.salud_general)"
                              x-text="indicadores.salud_general + '%'">
                            {{ $indicadores['salud_general'] }}%
                        </span>
                    </div>
                    <div class="text-2xl font-black transition-colors"
                         :class="textColor(indicadores.salud_general)"
                         x-text="estadoTexto(indicadores.salud_general)">
                        Óptimo
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 font-medium"
                       x-text="vehiculoModelo + ' • ' + vehiculoMatricula"></p>
                    <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 mt-4 overflow-hidden border border-slate-300/80 dark:border-white/5">
                        <div class="h-2.5 rounded-full transition-all duration-500"
                             :class="barColor(indicadores.salud_general)"
                             :style="'width: ' + indicadores.salud_general + '%'"></div>
                    </div>
                </div>

                <!-- KPI 2: Alerta Preventiva -->
                <div class="p-6 rounded-3xl bg-white border-2 border-red-300/80 border-t-4 border-t-caribe-red shadow-lg shadow-slate-200/80 dark:bg-gradient-to-br dark:from-[#2D0B0E] dark:via-[#1D0608] dark:to-[#0A192F] dark:border-red-500/40 dark:shadow-none relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <div class="absolute -right-8 -top-8 w-24 h-24 bg-caribe-red/10 dark:bg-caribe-red/20 rounded-full blur-2xl group-hover:bg-caribe-red/30 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-caribe-red dark:text-red-300">Alerta Preventiva</span>
                        <span class="px-2.5 py-1 rounded-full bg-red-100 text-caribe-red border border-red-300 dark:bg-red-500/30 dark:text-red-200 dark:border-red-500/40 text-[10px] font-black uppercase tracking-wider shadow-2xs"
                              x-text="indicadores.km_restantes_aceite <= 1500 ? '¡Próximo!' : 'Al día'">
                            ¡Próximo!
                        </span>
                    </div>
                    <div class="text-2xl font-black text-caribe-red dark:text-white"
                         x-text="'En ' + Number(indicadores.km_restantes_aceite).toLocaleString() + ' km'"></div>
                    <p class="text-xs text-slate-700 dark:text-red-200 mt-1 font-medium">Aceite 10W-30 & Filtro Sellado</p>
                    <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 mt-4 overflow-hidden border border-slate-300/80 dark:border-white/5">
                        <div class="bg-gradient-to-r from-amber-500 to-caribe-red h-2.5 rounded-full transition-all duration-500"
                             :style="'width: ' + indicadores.aceite_vida + '%'"></div>
                    </div>
                </div>

                <!-- KPI 3: Cita en Taller -->
                <div class="p-6 rounded-3xl bg-white border-2 border-sky-300/80 border-t-4 border-t-caribe-blueAtlantic shadow-lg shadow-slate-200/80 dark:bg-gradient-to-br dark:from-[#06203D] dark:to-[#0A192F] dark:border-sky-500/40 dark:shadow-none relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <div class="absolute -right-8 -top-8 w-24 h-24 bg-sky-500/15 rounded-full blur-2xl group-hover:bg-sky-500/25 transition-all"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Cita Programada</span>
                        <span class="w-8 h-8 rounded-xl bg-sky-100 text-caribe-blueAtlantic dark:bg-sky-500/20 dark:text-sky-300 flex items-center justify-center font-bold text-xs border border-sky-300 dark:border-sky-500/30 shadow-2xs">
                            📅
                        </span>
                    </div>
                    <template x-if="proximaCita">
                        <div>
                            <div class="text-xl font-black text-slate-900 dark:text-white capitalize" x-text="proximaCita.fecha_legible"></div>
                            <p class="text-xs text-caribe-blueNavy dark:text-sky-200 mt-1 font-semibold truncate" x-text="proximaCita.servicio"></p>
                            <div class="mt-4 flex items-center gap-2 text-[11px] text-emerald-600 dark:text-emerald-400 font-bold">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                                <span x-text="proximaCita.codigo + ' • ' + proximaCita.estatus"></span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!proximaCita">
                        <div>
                            <div class="text-xl font-black text-slate-900 dark:text-white">Sin Cita Activa</div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">Agenda tu próximo turno abajo</p>
                            <a href="#agendar-cita" class="mt-4 inline-flex items-center gap-1.5 text-[11px] text-caribe-red dark:text-caribe-redLight font-bold hover:underline">
                                <span>Reservar ahora →</span>
                            </a>
                        </div>
                    </template>
                </div>

                <!-- KPI 4: Historial en Recinto -->
                <div class="p-6 rounded-3xl bg-white border-2 border-slate-300/80 border-t-4 border-t-slate-800 dark:border-t-slate-400 shadow-lg shadow-slate-200/80 dark:bg-gradient-to-br dark:from-[#0F1E36] dark:to-[#07162C] dark:border-slate-700 dark:shadow-none relative overflow-hidden group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Citas Registradas</span>
                        <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-800 dark:bg-white/10 dark:text-white flex items-center justify-center font-black text-xs border border-slate-300 dark:border-white/10 shadow-2xs"
                              x-text="citas.length">
                            {{ $citas->count() }}
                        </span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 dark:text-white">100% Garantía</div>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 font-medium">Repuestos & Mano de Obra</p>
                    <a href="#historial-citas" class="mt-4 text-[11px] text-caribe-blueAtlantic dark:text-sky-400 font-bold flex items-center gap-1.5 hover:underline">
                        <span>Ver historial en sistema</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

            </div>

            <!-- SECCIÓN: TARJETA DE VIDA VEHICULAR PERSONALIZADA -->
            <div id="tarjeta-vida" class="bg-white border-2 border-slate-200/90 shadow-2xl dark:bg-gradient-to-br dark:from-[#0A192F] dark:via-[#0D223E] dark:to-[#07162C] dark:border-slate-700 dark:shadow-2xl rounded-3xl overflow-hidden transition-all duration-200">
                
                <!-- Encabezado de la Ficha / Pasaporte (Diseño Prestigio) -->
                <div class="bg-gradient-to-r from-caribe-blueDeep via-caribe-blue to-caribe-blueNavy dark:from-[#07162C] dark:via-[#0B2545] dark:to-[#0D223E] p-8 sm:p-10 text-white relative overflow-hidden">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-md text-sky-200 border border-white/15 text-xs font-bold uppercase tracking-wider mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-caribe-red animate-pulse"></span>
                                Pasaporte Automotriz Digital
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">
                                Tarjeta de Vida Vehicular
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 mt-1">
                                Seguimiento biométrico del desgaste mecánico en San Juan Bautista, Margarita.
                            </p>
                        </div>

                        <!-- Badge del Vehículo Vinculado -->
                        <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center gap-4 shadow-lg">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center font-black text-lg shadow-md border border-white/30 transition-colors duration-300"
                                 :style="'background-color: ' + colorVehiculoHex(editandoVehiculo ? formVehiculo.color : vehiculoColor)">
                                🚗
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-[10px] text-slate-300 uppercase font-bold tracking-wider">Unidad Vinculada</span>
                                    <button type="button" @click="editandoVehiculo = !editandoVehiculo" class="text-[10px] font-bold text-sky-300 hover:text-white underline cursor-pointer">
                                        <span x-text="editandoVehiculo ? 'Cerrar' : 'Editar'"></span>
                                    </button>
                                </div>
                                <div class="text-base font-black text-white" x-text="vehiculoModelo"></div>
                                <div class="flex items-center gap-2.5 text-xs mt-1">
                                    <span class="px-2 py-0.5 rounded bg-white text-slate-900 font-mono font-bold text-[10px] shadow-xs" x-text="'PLACA: ' + vehiculoMatricula"></span>
                                    <span class="text-slate-300 text-[11px] font-medium" x-show="vehiculoAnio" x-text="'Año: ' + vehiculoAnio"></span>
                                    <span class="text-slate-300 text-[11px] font-medium" x-show="vehiculoColor" x-text="'• ' + vehiculoColor"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Editor rápido de datos del vehículo -->
                    <div x-show="editandoVehiculo" x-transition class="mt-6 p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 space-y-4" style="display: none;">
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-200 mb-1">Modelo</label>
                                <input type="text" x-model="formVehiculo.modelo" class="w-full py-2 px-3 rounded-xl bg-slate-900/70 border border-white/20 text-white text-xs font-semibold outline-none focus:border-sky-400">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-200 mb-1">Matrícula</label>
                                <input type="text" x-model="formVehiculo.matricula" class="w-full py-2 px-3 rounded-xl bg-slate-900/70 border border-white/20 text-white text-xs font-semibold uppercase outline-none focus:border-sky-400">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-200 mb-1">Año</label>
                                <input type="number" x-model="formVehiculo.anio" min="1950" max="{{ date('Y') + 1 }}" class="w-full py-2 px-3 rounded-xl bg-slate-900/70 border border-white/20 text-white text-xs font-semibold outline-none focus:border-sky-400">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-200 mb-1">Color</label>
                                <input type="text" list="colores-vehiculo" x-model="formVehiculo.color" placeholder="Ej. Blanco, Azul, Rojo..." class="w-full py-2 px-3 rounded-xl bg-slate-900/70 border border-white/20 text-white text-xs font-semibold outline-none focus:border-sky-400">
                                <datalist id="colores-vehiculo">
                                    <option value="Blanco">
                                    <option value="Negro">
                                    <option value="Plata">
                                    <option value="Gris">
                                    <option value="Rojo">
                                    <option value="Vinotinto">
                                    <option value="Azul">
                                    <option value="Azul Marino">
                                    <option value="Verde">
                                    <option value="Amarillo">
                                    <option value="Naranja">
                                    <option value="Dorado">
                                    <option value="Beige">
                                    <option value="Marrón">
                                </datalist>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span x-show="errorVehiculo" x-text="errorVehiculo" class="text-xs font-bold text-red-300"></span>
                            <div class="ml-auto flex items-center gap-2">
                                <button type="button" @click="guardarVehiculo()" :disabled="guardandoVehiculo" class="px-4 py-2 rounded-xl bg-caribe-red hover:bg-caribe-darkRed text-white text-xs font-bold transition cursor-pointer disabled:opacity-60">
                                    <span x-text="guardandoVehiculo ? 'Guardando...' : 'Guardar Vehículo'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div x-show="mensajeVehiculo" x-transition class="mt-4 px-4 py-2 rounded-xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-200 text-xs font-bold" x-text="mensajeVehiculo" style="display: none;"></div>

                    <!-- Datos Rápidos de Odómetro -->
                    <div class="mt-8 pt-6 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-6 text-xs">
                        <div>
                            <span class="text-slate-300 block font-medium">Odómetro Actual:</span>
                            <span class="text-lg font-mono font-black text-white" x-text="Number(odometro).toLocaleString() + ' km'"></span>
                        </div>
                        <div>
                            <span class="text-slate-300 block font-medium">Último Servicio en Recinto:</span>
                            <span class="text-sm font-bold text-white" x-text="Number(ultimoServicioKm).toLocaleString() + ' km'"></span>
                        </div>
                        <div>
                            <span class="text-slate-300 block font-medium">Próximo Cambio de Aceite:</span>
                            <span class="text-sm font-bold text-caribe-redLight" x-text="Number(indicadores.proximo_aceite_km).toLocaleString() + ' km'"></span>
                        </div>
                        <div>
                            <span class="text-slate-300 block font-medium">Dueño Registrado:</span>
                            <span class="text-sm font-bold text-white">{{ Auth::user()->name }}</span>
                        </div>
                    </div>
                </div>

                <!-- Cuerpo de la Tarjeta: 6 Componentes Clave con Fuerte Presencia -->
                <div class="p-8 sm:p-10 space-y-8 bg-slate-50/60 dark:bg-transparent">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900 dark:text-white">Estado de Salud Preventivo</h3>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Semáforo de vida útil de consumibles y piezas clave en tiempo real.</p>
                        </div>

                        <!-- Sumador de Km + Botón de Reposición Completa -->
                        <div class="flex flex-col items-end gap-1.5">
                            <div class="flex flex-wrap items-center justify-end gap-2.5">
                                <input type="number" 
                                       min="1"
                                       x-model="nuevoKm" 
                                       @keydown.enter.prevent="actualizarKm()"
                                       placeholder="Km a sumar (ej. 150)..." 
                                       class="text-xs py-2.5 px-4 bg-white border-2 border-slate-300 text-slate-900 focus:bg-white focus:border-caribe-blueAtlantic dark:bg-slate-900 dark:border-slate-700 dark:text-white rounded-xl w-44 sm:w-48 focus:ring-1 focus:ring-sky-400 outline-none transition shadow-2xs font-semibold" />
                                <button type="button"
                                        @click="actualizarKm()" 
                                        :disabled="guardandoKm"
                                        class="text-xs font-bold px-4 py-2.5 bg-caribe-red hover:bg-caribe-darkRed text-white rounded-xl transition shadow-md shadow-caribe-red/25 cursor-pointer disabled:opacity-60">
                                    <span x-text="guardandoKm ? 'Sumando...' : '+ Sumar Km'"></span>
                                </button>
                                <button type="button"
                                        @click="panelReposicion = !panelReposicion"
                                        title="Elige qué componentes reponer y en qué porcentaje"
                                        class="text-xs font-bold px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition shadow-md shadow-emerald-600/25 cursor-pointer inline-flex items-center gap-1.5">
                                    <span>↺</span>
                                    <span x-text="panelReposicion ? 'Cerrar Reposición' : 'Registrar Reposición'"></span>
                                </button>
                            </div>
                            <span x-show="errorKm" x-text="errorKm" class="text-[11px] font-bold text-caribe-red" style="display: none;"></span>
                            <span x-show="mensajeKm" x-text="'✓ ' + mensajeKm" class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400" style="display: none;"></span>
                        </div>
                    </div>

                    <!-- Panel de Reposición Selectiva -->
                    <div x-show="panelReposicion" x-transition class="p-6 rounded-2xl bg-white border-2 border-emerald-300/80 dark:bg-slate-900/80 dark:border-emerald-500/30 shadow-lg space-y-5" style="display: none;">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-200 dark:border-white/10">
                            <div>
                                <h4 class="text-sm font-black text-slate-900 dark:text-white">Reposición Selectiva de Componentes</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Marca qué piezas o fluidos se repusieron y ajusta el porcentaje al que quedaron.</p>
                            </div>
                            <button type="button" @click="seleccionarTodosReposicion()" class="text-xs font-bold text-caribe-blueAtlantic dark:text-sky-400 hover:underline cursor-pointer self-start sm:self-center">
                                Seleccionar todos (100%)
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <template x-for="item in reposicionItems" :key="item.key">
                                <div class="p-3.5 rounded-xl border-2 transition-all"
                                     :class="item.seleccionado ? 'border-emerald-400 bg-emerald-50/60 dark:bg-emerald-950/30 dark:border-emerald-500/50' : 'border-slate-200 bg-slate-50/70 dark:border-white/10 dark:bg-white/5'">
                                    <div class="flex items-center justify-between gap-2">
                                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                            <input type="checkbox" x-model="item.seleccionado" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-600">
                                            <span class="text-xs font-bold text-slate-900 dark:text-white" x-text="item.label"></span>
                                        </label>
                                        <span class="text-[11px] font-black px-2 py-0.5 rounded-full border"
                                              :class="badgeColor(indicadores[item.vidaKey])"
                                              x-text="'Actual: ' + indicadores[item.vidaKey] + '%'"></span>
                                    </div>

                                    <div x-show="item.seleccionado" x-transition class="mt-3 pt-3 border-t border-slate-200/80 dark:border-white/10 space-y-2">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300">Nuevo nivel:</span>
                                            <div class="flex items-center gap-1.5">
                                                <button type="button" @click="item.porcentaje = 50" class="px-2 py-0.5 rounded text-[10px] font-bold border border-slate-300 dark:border-white/15 hover:bg-slate-200 dark:hover:bg-white/10 text-slate-700 dark:text-slate-200 cursor-pointer">50%</button>
                                                <button type="button" @click="item.porcentaje = 75" class="px-2 py-0.5 rounded text-[10px] font-bold border border-slate-300 dark:border-white/15 hover:bg-slate-200 dark:hover:bg-white/10 text-slate-700 dark:text-slate-200 cursor-pointer">75%</button>
                                                <button type="button" @click="item.porcentaje = 100" class="px-2 py-0.5 rounded text-[10px] font-bold border border-slate-300 dark:border-white/15 hover:bg-slate-200 dark:hover:bg-white/10 text-slate-700 dark:text-slate-200 cursor-pointer">100%</button>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <input type="range" min="5" max="100" step="5" x-model="item.porcentaje" class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                                            <div class="flex items-center gap-1 shrink-0">
                                                <input type="number" min="1" max="100" x-model="item.porcentaje" class="w-14 py-1 px-2 text-xs font-black text-center rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-white outline-none">
                                                <span class="text-xs font-bold text-slate-500">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                            <input type="text" x-model="reposicionNotas" placeholder="Nota opcional (ej. Cambio de aceite Motul 10W-30)..."
                                   class="flex-1 text-xs py-2.5 px-4 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white outline-none focus:border-emerald-500">
                            <button type="button" @click="registrarReposicion()" :disabled="guardandoReposicion"
                                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-md shadow-emerald-600/25 transition cursor-pointer disabled:opacity-60 shrink-0">
                                <span x-text="guardandoReposicion ? 'Guardando...' : 'Confirmar Reposición (' + reposicionItems.filter(i => i.seleccionado).length + ')'"></span>
                            </button>
                        </div>
                        <div x-show="errorReposicion" x-text="errorReposicion" class="text-xs font-bold text-caribe-red" style="display: none;"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- 1: Aceite -->
                        <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-md hover:shadow-xl dark:bg-white/5 dark:border-white/10 dark:hover:bg-white/10 dark:shadow-none space-y-3.5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">🛢️ Aceite Semi-Sintético</span>
                                <span class="text-xs font-black px-2 py-0.5 rounded-full border transition-colors"
                                      :class="badgeColor(indicadores.aceite_vida)"
                                      x-text="indicadores.aceite_vida + '% Vida'"></span>
                            </div>
                            <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-300/80 dark:border-white/5">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                     :class="barColor(indicadores.aceite_vida)"
                                     :style="'width: ' + indicadores.aceite_vida + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400 font-medium">
                                <span x-text="'Restan: ~' + Number(indicadores.km_restantes_aceite).toLocaleString() + ' km'"></span>
                                <span class="font-bold transition-colors"
                                      :class="textColor(indicadores.aceite_vida)"
                                      x-text="estadoTexto(indicadores.aceite_vida)"></span>
                            </div>
                        </div>

                        <!-- 2: Frenos -->
                        <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-md hover:shadow-xl dark:bg-white/5 dark:border-white/10 dark:hover:bg-white/10 dark:shadow-none space-y-3.5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">🛑 Pastillas Cerámicas</span>
                                <span class="text-xs font-black px-2 py-0.5 rounded-full border transition-colors"
                                      :class="badgeColor(indicadores.frenos_vida)"
                                      x-text="indicadores.frenos_vida + '% Vida'"></span>
                            </div>
                            <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-300/80 dark:border-white/5">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                     :class="barColor(indicadores.frenos_vida)"
                                     :style="'width: ' + indicadores.frenos_vida + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400 font-medium">
                                <span x-text="'Restan: ~' + Number(indicadores.frenos_restantes).toLocaleString() + ' km'"></span>
                                <span class="font-bold transition-colors"
                                      :class="textColor(indicadores.frenos_vida)"
                                      x-text="estadoTexto(indicadores.frenos_vida)"></span>
                            </div>
                        </div>

                        <!-- 3: Refrigerante -->
                        <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-md hover:shadow-xl dark:bg-white/5 dark:border-white/10 dark:hover:bg-white/10 dark:shadow-none space-y-3.5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">❄️ Coolant Orgánico</span>
                                <span class="text-xs font-black px-2 py-0.5 rounded-full border transition-colors"
                                      :class="badgeColor(indicadores.coolant_vida)"
                                      x-text="indicadores.coolant_vida + '% Vida'"></span>
                            </div>
                            <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-300/80 dark:border-white/5">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                     :class="barColor(indicadores.coolant_vida)"
                                     :style="'width: ' + indicadores.coolant_vida + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400 font-medium">
                                <span x-text="'Restan: ~' + Number(indicadores.coolant_restantes).toLocaleString() + ' km'"></span>
                                <span class="font-bold transition-colors"
                                      :class="textColor(indicadores.coolant_vida)"
                                      x-text="estadoTexto(indicadores.coolant_vida)"></span>
                            </div>
                        </div>

                        <!-- 4: Alineación -->
                        <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-md hover:shadow-xl dark:bg-white/5 dark:border-white/10 dark:hover:bg-white/10 dark:shadow-none space-y-3.5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">🔄 Alineación & Rotación</span>
                                <span class="text-xs font-black px-2 py-0.5 rounded-full border transition-colors"
                                      :class="badgeColor(indicadores.alineacion_vida)"
                                      x-text="indicadores.alineacion_vida + '% Vida'"></span>
                            </div>
                            <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-300/80 dark:border-white/5">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                     :class="barColor(indicadores.alineacion_vida)"
                                     :style="'width: ' + indicadores.alineacion_vida + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400 font-medium">
                                <span x-text="'Restan: ~' + Number(indicadores.alineacion_restantes).toLocaleString() + ' km'"></span>
                                <span class="font-bold transition-colors"
                                      :class="textColor(indicadores.alineacion_vida)"
                                      x-text="estadoTexto(indicadores.alineacion_vida)"></span>
                            </div>
                        </div>

                        <!-- 5: Batería -->
                        <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-md hover:shadow-xl dark:bg-white/5 dark:border-white/10 dark:hover:bg-white/10 dark:shadow-none space-y-3.5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">⚡ Batería & Alternador</span>
                                <span class="text-xs font-black px-2 py-0.5 rounded-full border transition-colors"
                                      :class="badgeColor(indicadores.bateria_vida)"
                                      x-text="indicadores.bateria_vida + '% Vida'"></span>
                            </div>
                            <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-300/80 dark:border-white/5">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                     :class="barColor(indicadores.bateria_vida)"
                                     :style="'width: ' + indicadores.bateria_vida + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400 font-medium">
                                <span x-text="'Restan: ~' + Number(indicadores.bateria_restantes).toLocaleString() + ' km'"></span>
                                <span class="font-bold transition-colors"
                                      :class="textColor(indicadores.bateria_vida)"
                                      x-text="estadoTexto(indicadores.bateria_vida)"></span>
                            </div>
                        </div>

                        <!-- 6: Filtros -->
                        <div class="p-5 rounded-2xl bg-white border-2 border-slate-200/90 shadow-md hover:shadow-xl dark:bg-white/5 dark:border-white/10 dark:hover:bg-white/10 dark:shadow-none space-y-3.5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">💨 Filtro de Aire y Cabina</span>
                                <span class="text-xs font-black px-2 py-0.5 rounded-full border transition-colors"
                                      :class="badgeColor(indicadores.filtros_vida)"
                                      x-text="indicadores.filtros_vida + '% Vida'"></span>
                            </div>
                            <div class="w-full bg-slate-200/80 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden border border-slate-300/80 dark:border-white/5">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                     :class="barColor(indicadores.filtros_vida)"
                                     :style="'width: ' + indicadores.filtros_vida + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-400 font-medium">
                                <span x-text="'Restan: ~' + Number(indicadores.filtros_restantes).toLocaleString() + ' km'"></span>
                                <span class="font-bold transition-colors"
                                      :class="textColor(indicadores.filtros_vida)"
                                      x-text="estadoTexto(indicadores.filtros_vida)"></span>
                            </div>
                        </div>

                    </div>

                    <!-- Diagnóstico Directo del Taller -->
                    <div class="p-6 rounded-2xl bg-gradient-to-r from-slate-50 via-white to-slate-50 dark:from-[#06152B] dark:via-[#091E3B] dark:to-[#06152B] border-2 border-slate-200/90 shadow-md dark:shadow-none dark:border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 transition-all">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-caribe-red text-white flex items-center justify-center shrink-0 font-black text-sm shadow-md shadow-caribe-red/30">
                                CA
                            </div>
                            <div>
                                <h5 class="text-xs font-extrabold text-slate-900 dark:text-white uppercase tracking-wider">Recomendación del Taller Caribe</h5>
                                <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                                    "Tu <span class="font-bold" x-text="vehiculoModelo"></span> se mantiene monitoreado. Te recomendamos mantener al día tu próximo servicio a los <span class="font-bold" x-text="Number(indicadores.proximo_aceite_km).toLocaleString() + ' km'"></span> para prolongar la vida útil de tu motor en Margarita."
                                </p>
                            </div>
                        </div>
                        <a href="#agendar-cita" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-caribe-red hover:bg-caribe-darkRed text-white text-xs font-extrabold shadow-md shadow-caribe-red/30 shrink-0 transition">
                            <span>Agendar Servicio Sugerido</span>
                        </a>
                    </div>

                </div>

            </div>

            <!-- SECCIÓN: AGENDAR CITA EN EL TALLER (SEGMENTADO Y DINÁMICO) -->
            <div id="agendar-cita" class="bg-white border-2 border-slate-200/90 shadow-2xl dark:bg-gradient-to-br dark:from-[#0A192F] dark:to-[#0E2442] dark:border-slate-700 dark:shadow-2xl rounded-3xl p-8 sm:p-10 transition-colors">
                
                <div class="max-w-3xl mb-8">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-red-100 text-caribe-red border border-red-200 dark:bg-caribe-red/20 dark:border-caribe-red/40 dark:text-caribe-redLight text-xs font-bold uppercase tracking-wider mb-3 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-caribe-red"></span>
                        Reserva Online Prioritaria
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                        Agendar Cita en el Taller Mecánico
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                        Elige el servicio y turno que más te convenga. Asignamos técnico y fosa previo a tu llegada.
                    </p>
                </div>

                <!-- Confirmación de Cita -->
                <div x-show="citaEnviada && ultimaCita" 
                     x-transition 
                     class="p-6 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-950 dark:bg-emerald-950/80 dark:border-emerald-500/40 dark:text-emerald-200 mb-8 shadow-md"
                     style="display: none;">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-black text-lg shrink-0 shadow-md">
                            ✓
                        </div>
                        <div class="flex-1">
                            <h4 class="text-base font-bold text-slate-900 dark:text-white">¡Cita Registrada con Éxito en Caribe Atlántico!</h4>
                            <p class="text-xs text-emerald-900 dark:text-emerald-300 mt-1">
                                Solicitud para <strong x-text="ultimaCita?.servicio"></strong> el día <strong x-text="ultimaCita?.fecha_legible"></strong> (<span x-text="ultimaCita?.turno"></span>) con código <strong x-text="'#' + (ultimaCita?.codigo ?? '')"></strong>.
                            </p>
                            <div class="mt-4 flex flex-wrap items-center gap-4">
                                <a :href="'https://wa.me/584122050350?text=' + encodeURIComponent('Hola Multiservicios Caribe Atlántico, he reservado una cita para mi ' + vehiculoModelo + ' (' + vehiculoMatricula + ') para el servicio de: ' + (ultimaCita?.servicio ?? '') + ' el día ' + (ultimaCita?.fecha_legible ?? '') + ' (' + (ultimaCita?.turno ?? '') + '). Código: #' + (ultimaCita?.codigo ?? ''))" 
                                   target="_blank" 
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md transition">
                                    <span>Confirmar por WhatsApp Inmediato</span>
                                </a>
                                <button type="button" @click="citaEnviada = false" class="text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white underline cursor-pointer">
                                    Agendar otra cita
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="agendar()" x-show="!citaEnviada" class="space-y-8">
                    
                    <!-- Selección de Servicio con Chips -->
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-3">
                            Selecciona el Tipo de Servicio
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                            <button type="button" 
                                    @click="citaServicio = 'Mantenimiento Preventivo Integral'"
                                    :class="citaServicio === 'Mantenimiento Preventivo Integral' ? 'bg-caribe-red text-white border-caribe-red shadow-lg shadow-caribe-red/30' : 'bg-slate-50 text-slate-800 border-slate-200/90 hover:bg-slate-100 dark:bg-white/5 dark:text-slate-300 dark:border-white/10 dark:hover:bg-white/10'"
                                    class="p-3.5 rounded-xl border-2 text-left font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                                <span>🛠️</span>
                                <span>Preventivo Integral</span>
                            </button>

                            <button type="button" 
                                    @click="citaServicio = 'Cambio de Aceite y Filtro Express'"
                                    :class="citaServicio === 'Cambio de Aceite y Filtro Express' ? 'bg-caribe-blueAtlantic text-white border-sky-400 shadow-lg shadow-sky-500/30' : 'bg-slate-50 text-slate-800 border-slate-200/90 hover:bg-slate-100 dark:bg-white/5 dark:text-slate-300 dark:border-white/10 dark:hover:bg-white/10'"
                                    class="p-3.5 rounded-xl border-2 text-left font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                                <span>🛢️</span>
                                <span>Aceite & Filtro Express</span>
                            </button>

                            <button type="button" 
                                    @click="citaServicio = 'Diagnóstico Computarizado por Escáner'"
                                    :class="citaServicio === 'Diagnóstico Computarizado por Escáner' ? 'bg-indigo-600 text-white border-indigo-400 shadow-lg shadow-indigo-500/30' : 'bg-slate-50 text-slate-800 border-slate-200/90 hover:bg-slate-100 dark:bg-white/5 dark:text-slate-300 dark:border-white/10 dark:hover:bg-white/10'"
                                    class="p-3.5 rounded-xl border-2 text-left font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                                <span>💻</span>
                                <span>Escáner / Check Engine</span>
                            </button>

                            <button type="button" 
                                    @click="citaServicio = 'Revisión y Cambio de Frenos'"
                                    :class="citaServicio === 'Revisión y Cambio de Frenos' ? 'bg-amber-600 text-white border-amber-400 shadow-lg shadow-amber-500/30' : 'bg-slate-50 text-slate-800 border-slate-200/90 hover:bg-slate-100 dark:bg-white/5 dark:text-slate-300 dark:border-white/10 dark:hover:bg-white/10'"
                                    class="p-3.5 rounded-xl border-2 text-left font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                                <span>🛑</span>
                                <span>Frenos & Tren Delantero</span>
                            </button>

                            <button type="button" 
                                    @click="citaServicio = 'Alineación, Balanceo y Tren Delantero'"
                                    :class="citaServicio === 'Alineación, Balanceo y Tren Delantero' ? 'bg-emerald-600 text-white border-emerald-400 shadow-lg shadow-emerald-500/30' : 'bg-slate-50 text-slate-800 border-slate-200/90 hover:bg-slate-100 dark:bg-white/5 dark:text-slate-300 dark:border-white/10 dark:hover:bg-white/10'"
                                    class="p-3.5 rounded-xl border-2 text-left font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                                <span>🔄</span>
                                <span>Alineación & Balanceo</span>
                            </button>

                            <button type="button" 
                                    @click="citaServicio = 'Mantenimiento de Aire Acondicionado'"
                                    :class="citaServicio === 'Mantenimiento de Aire Acondicionado' ? 'bg-rose-600 text-white border-rose-400 shadow-lg shadow-rose-500/30' : 'bg-slate-50 text-slate-800 border-slate-200/90 hover:bg-slate-100 dark:bg-white/5 dark:text-slate-300 dark:border-white/10 dark:hover:bg-white/10'"
                                    class="p-3.5 rounded-xl border-2 text-left font-bold transition flex items-center gap-2 cursor-pointer shadow-2xs">
                                <span>❄️</span>
                                <span>Aire Acondicionado</span>
                            </button>
                        </div>
                    </div>

                    <!-- Fecha, Turno y Vehículo -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Fecha de Visita
                            </label>
                            <input type="date" 
                                   x-model="citaFecha" 
                                   min="{{ date('Y-m-d') }}"
                                   required 
                                   class="w-full py-3 px-4 rounded-xl bg-slate-50 border-2 border-slate-300 text-slate-900 focus:bg-white focus:border-caribe-blueAtlantic dark:bg-slate-900 dark:border-slate-700 dark:text-white text-xs font-semibold focus:border-sky-400 outline-none shadow-2xs" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Turno Preferido
                            </label>
                            <select x-model="citaTurno" class="w-full py-3 px-4 rounded-xl bg-slate-50 border-2 border-slate-300 text-slate-900 focus:bg-white focus:border-caribe-blueAtlantic dark:bg-slate-900 dark:border-slate-700 dark:text-white text-xs font-semibold focus:border-sky-400 outline-none shadow-2xs">
                                <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white" value="Mañana (8:00 AM - 12:00 PM)">Mañana (8:00 AM - 12:00 PM)</option>
                                <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white" value="Tarde (1:00 PM - 5:00 PM)">Tarde (1:00 PM - 5:00 PM)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                                Vehículo Registrado
                            </label>
                            <input type="text" 
                                   :value="vehiculoModelo + ' (' + vehiculoMatricula + ')'" 
                                   readonly 
                                   class="w-full py-3 px-4 rounded-xl bg-slate-100 border-2 border-slate-300 text-slate-700 dark:bg-slate-900/60 dark:border-slate-800 dark:text-slate-400 text-xs font-bold cursor-not-allowed shadow-2xs" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-2">
                            Notas o Síntomas del Vehículo (Opcional)
                        </label>
                        <input type="text"
                               x-model="citaNotas"
                               placeholder="Ej. Ruido leve al frenar o revisión de presión de cauchos..."
                               class="w-full py-3 px-4 rounded-xl bg-slate-50 border-2 border-slate-300 text-slate-900 focus:bg-white focus:border-caribe-blueAtlantic dark:bg-slate-900 dark:border-slate-700 dark:text-white text-xs font-semibold focus:border-sky-400 outline-none shadow-2xs" />
                    </div>

                    <div x-show="errorCita" x-text="errorCita" class="p-3 rounded-xl bg-red-50 border border-red-200 text-caribe-red dark:bg-red-950/60 dark:border-red-500/40 dark:text-red-300 text-xs font-bold" style="display: none;"></div>

                    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <span class="text-xs text-slate-600 dark:text-slate-400 font-medium">
                            📍 Taller en Carretera Nacional San Juan Bautista, Sector Carapacho.
                        </span>

                        <button type="submit" 
                                :disabled="guardandoCita"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-caribe-red hover:bg-caribe-darkRed text-white text-xs font-extrabold uppercase tracking-wider shadow-xl shadow-caribe-red/30 transition transform hover:-translate-y-0.5 cursor-pointer disabled:opacity-60">
                            <span x-text="guardandoCita ? 'Guardando Cita...' : 'Confirmar Cita en Taller'"></span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- SECCIÓN: HISTORIAL DE CITAS Y ÓRDENES EN TIEMPO REAL -->
            <div id="historial-citas" class="bg-white border-2 border-slate-200/90 shadow-2xl dark:bg-[#0A192F] dark:border-slate-800 dark:shadow-xl rounded-3xl p-8 transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200 dark:border-white/10">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white">Mis Citas & Órdenes de Servicio</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Sincronizado en tiempo real con el sistema de taller.</p>
                    </div>
                    <span class="text-xs font-black px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border-2 border-emerald-300 dark:bg-emerald-500/20 dark:text-emerald-300 dark:border-emerald-500/30 shadow-2xs">
                        Garantía Caribe Vigente
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b-2 border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-400 font-black uppercase tracking-wider text-[11px] bg-slate-50 dark:bg-transparent">
                                <th class="py-3 px-3">Código</th>
                                <th class="py-3 px-3">Fecha</th>
                                <th class="py-3 px-3">Servicio</th>
                                <th class="py-3 px-3">Vehículo</th>
                                <th class="py-3 px-3">Turno</th>
                                <th class="py-3 px-3 text-right">Estatus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800/60 font-medium text-slate-800 dark:text-slate-300">
                            <template x-if="citas.length === 0">
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                        Aún no tienes citas registradas. ¡Agenda tu primera cita en el formulario superior!
                                    </td>
                                </tr>
                            </template>
                            <template x-for="cita in citas" :key="cita.id">
                                <tr class="hover:bg-slate-50/80 dark:hover:bg-white/5 transition-colors">
                                    <td class="py-4 px-3 font-mono font-bold text-slate-900 dark:text-white" x-text="'#' + cita.codigo"></td>
                                    <td class="py-4 px-3 text-slate-600 dark:text-slate-400" x-text="cita.fecha_legible"></td>
                                    <td class="py-4 px-3 font-bold text-slate-900 dark:text-white" x-text="cita.servicio"></td>
                                    <td class="py-4 px-3 font-semibold" x-text="cita.vehiculo_descripcion"></td>
                                    <td class="py-4 px-3 text-slate-600 dark:text-slate-400" x-text="cita.turno"></td>
                                    <td class="py-4 px-3 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black border"
                                                  :class="{
                                                      'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-500/20 dark:text-emerald-300 dark:border-emerald-500/30': cita.estatus === 'Completada' || cita.estatus === 'Confirmada',
                                                      'bg-teal-100 text-teal-800 border-teal-200 dark:bg-teal-500/20 dark:text-teal-300 dark:border-teal-500/30': cita.estatus === 'Reposición',
                                                      'bg-sky-100 text-sky-800 border-sky-200 dark:bg-sky-500/20 dark:text-sky-300 dark:border-sky-500/30': cita.estatus === 'En Taller',
                                                      'bg-slate-100 text-slate-600 border-slate-200 dark:bg-white/10 dark:text-slate-400 dark:border-white/10': cita.estatus === 'Cancelada'
                                                  }"
                                                  x-text="cita.estatus"></span>
                                            <button type="button"
                                                    x-show="cita.estatus === 'Confirmada'"
                                                    @click="cancelarCita(cita.id)"
                                                    title="Cancelar cita"
                                                    class="text-[10px] font-bold text-caribe-red hover:underline cursor-pointer">
                                                Cancelar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
