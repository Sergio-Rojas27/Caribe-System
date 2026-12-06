# Informe de Desarrollo y Aplicación de Metodología Ágil Scrumban

**Proyecto:** Sistema Web y Tarjeta de Vida Vehicular — *Multiservicios Caribe Atlántico 2022 C.A.*  
**Ubicación del Recinto:** Carretera Nacional San Juan Bautista, Sector Carapacho, Municipio Díaz, Estado Nueva Esparta.  
**Stack Tecnológico:** Laravel (PHP 8.3), MySQL, Blade, Tailwind CSS, Alpine.js, Vite.  
**Fecha del Informe:** 06 de diciembre de 2026  

---

## 1. Introducción

El presente informe documenta el proceso de diseño, desarrollo e implementación del sistema web para **Multiservicios Caribe Atlántico 2022 C.A.**, el cual combina una vitrina informativa para nuevos clientes, un sistema de agendamiento de citas en taller y una **Tarjeta de Vida Vehicular** personalizada con seguimiento preventivo en tiempo real.

Para la gestión y ejecución del proyecto se adoptó la metodología ágil **Scrumban**, combinando la planificación iterativa mediante **sprints cortos** propia de *Scrum* con la gestión visual del flujo de trabajo y control de trabajo en progreso (*WIP*) propia de *Kanban*.

---

## 2. ¿Por qué se utilizó Scrumban?

El desarrollo de este sistema se ejecutó **en simultáneo con otros proyectos paralelos**, lo que generaba restricciones reales de tiempo, cambios frecuentes de contexto y la necesidad de entregar avances funcionales verificables en ventanas cortas de trabajo. Bajo ese escenario, ni Scrum puro ni Kanban puro resultaban suficientes por sí solos:

| Necesidad del Entorno Multiproyecto | Aporte de Scrum | Aporte de Kanban | Solución Scrumban Aplicada |
| :--- | :--- | :--- | :--- |
| **Trabajo en paralelo con otros proyectos** | Sprints cortos con metas acotadas | Tablero visual persistente para retomar rápido | Sprints de objetivos concretos respaldados por un tablero de estado continuo |
| **Riesgo de tareas inconclusas al cambiar de proyecto** | Compromiso por iteración | Límites de Trabajo en Progreso (**WIP**) | Límite máximo de **2 tareas en progreso** simultáneo antes de abrir una nueva |
| **Requisitos evolutivos del cliente** | Revisión al cierre de cada incremento | Flujo *pull* bajo demanda sin rigidez | Incorporación ordenada de ajustes visuales y funcionales en el siguiente bloque |
| **Control técnico de calidad** | *Definition of Done (DoD)* por entrega | Detección temprana de cuellos de botella | Ninguna tarea pasaba a **Hecho** sin migración/build/caché verificados |

### Beneficios concretos observados
1. **Sprints cortos y enfocados:** Cada sprint agrupó un bloque cohesivo (identidad visual, registro/perfil, base de datos relacional, telemetría y reposición selectiva), permitiendo cerrar entregables completos antes de atender otros proyectos.
2. **Tablas de tareas por estado:** Mantener tarjetas claras (*Por Hacer → En Progreso → En Validación → Hecho*) eliminó la pérdida de contexto al retomar el código entre sesiones.
3. **Adaptabilidad sin retrabajo:** Permitió incorporar mejoras solicitadas sobre la marcha (como el modo claro/oscuro con doble logotipo, la suma incremental de odómetro y la reposición selectiva por porcentaje) sin desorganizar la arquitectura.

---

## 3. Políticas del Tablero Scrumban y Definición de Terminado (DoD)

- **Columnas del flujo:** `Backlog` → `Por Hacer (Sprint)` → `En Progreso (WIP ≤ 2)` → `Validación Técnica` → `Hecho`.
- **Límite WIP (Work In Progress):** Máximo 2 tareas activas en la columna *En Progreso*, garantizando que cada cambio en backend tuviera su contraparte en frontend antes de iniciar otro módulo.
- **Definition of Done (DoD):** Una tarea se consideraba **Hecha** únicamente cuando cumplía:
  1. Código implementado en controladores, modelos y vistas correspondientes.
  2. Migración ejecutada en MySQL (si aplica cambio de esquema).
  3. Compilación de estilos/scripts (`npm.cmd run build` con Vite) y limpieza/caché de vistas (`artisan view:clear` / `artisan view:cache`).
  4. Verificación de rutas y sintaxis sin errores.

---

## 4. Fases del Proyecto y Tablas de Tareas (Evidencia Scrumban)

### Fase 1: Inception, Levantamiento y Conformación del Product Backlog
**Objetivo:** Definir el alcance funcional del recinto automotriz, la identidad cromática oficial (rojo `#D32F2F`, blanco y tonos de azul marino `#07162C` / `#0A192F`) y priorizar los módulos del sistema.

| ID | Historia / Tarea del Backlog | Prioridad | Módulo | Estado |
| :--- | :--- | :--- | :--- | :--- |
| `PB-01` | Definir paleta de marca Caribe Atlántico y vitrina de servicios del recinto | Alta | UI / Landing | ✅ Hecho |
| `PB-02` | Rediseñar vistas de acceso (`login`, `register`, `profile`) y navegación simplificada | Alta | Autenticación | ✅ Hecho |
| `PB-03` | Implementar selector de tema Claro/Oscuro con logotipo adaptable | Media | UI / Componentes | ✅ Hecho |
| `PB-04` | Ampliar registro y perfil con datos personales y del vehículo en BD | Alta | Usuarios / BD | ✅ Hecho |
| `PB-05` | Modelar tablas relacionales `vehiculos` y `citas` con conexión en tiempo real | Crítica | Core / BD / API | ✅ Hecho |
| `PB-06` | Telemetría preventiva por kilometraje, colores dinámicos y reposición selectiva | Alta | Dashboard | ✅ Hecho |

---

### Fase 2 (Sprint 1): Identidad Visual, Navegación y Tema Claro/Oscuro
**Objetivo del Sprint:** Transformar la interfaz inicial en una experiencia acorde a la marca Caribe Atlántico, con navegación limpia (botón de 3 puntos / drawer) y soporte dual de tema claro y oscuro.

| ID | Tarea | Responsable / Rol | Artefacto / Evidencia en Código | Estado |
| :--- | :--- | :--- | :--- | :--- |
| `S1-01` | Reestructurar página principal como abreboca del recinto y simulador preventivo | Frontend | `Caribe_Atlantico/resources/views/welcome.blade.php` | ✅ Hecho |
| `S1-02` | Simplificar barra de navegación y añadir menú desplegable tipo drawer (3 puntos) | Frontend | `welcome.blade.php`, `layouts/navigation.blade.php` | ✅ Hecho |
| `S1-03` | Integrar botón de cambio Claro/Oscuro persistente en `localStorage` (`caribe_theme`) | Frontend | `resources/views/components/theme-toggle.blade.php` | ✅ Hecho |
| `S1-04` | Configurar doble logotipo (`Logo-Caribe-negro.png` en claro y `Logo-Caribe-removebg-preview.png` en oscuro) | Frontend | `welcome.blade.php`, `layouts/navigation.blade.php`, `layouts/guest.blade.php` | ✅ Hecho |
| `S1-05` | Ajustar contraste de tarjetas, inputs, modales y botones en modo claro y oscuro | Frontend | `resources/views/auth/*`, `resources/views/profile/*`, `resources/views/components/*` | ✅ Hecho |

---

### Fase 3 (Sprint 2): Registro Ampliado de Conductores y Edición de Perfil
**Objetivo del Sprint:** Capturar la información completa del conductor y su vehículo desde el registro inicial, validarla y permitir su edición en el perfil con persistencia en MySQL.

| ID | Tarea | Capa | Artefacto / Evidencia en Código | Estado |
| :--- | :--- | :--- | :--- | :--- |
| `S2-01` | Crear migración para añadir `nombre`, `apellido`, `cedula` (única), `telefono`, `modelo_vehiculo` y `matricula` a `users` | Base de Datos | `database/migrations/2026_11_22_192500_add_vehicle_and_profile_fields_to_users_table.php` | ✅ Hecho |
| `S2-02` | Actualizar atributos `#[Fillable]` en el modelo `User` | Modelo | `app/Models/User.php` | ✅ Hecho |
| `S2-03` | Validar y almacenar los 6 campos al registrar usuarios (normalizando matrícula a mayúsculas) | Controlador | `app/Http/Controllers/Auth/RegisteredUserController.php` | ✅ Hecho |
| `S2-04` | Actualizar reglas de validación en perfil (cédula única ignorando el propio ID) | Request / Controlador | `app/Http/Requests/ProfileUpdateRequest.php`, `app/Http/Controllers/ProfileController.php` | ✅ Hecho |
| `S2-05` | Añadir campos responsivos en formulario de registro y edición de perfil | Vistas Blade | `resources/views/auth/register.blade.php`, `resources/views/profile/partials/update-profile-information-form.blade.php` | ✅ Hecho |

---

### Fase 4 (Sprint 3): Arquitectura Relacional de Base de Datos y Flujo en Tiempo Real
**Objetivo del Sprint:** Sustituir datos estáticos por un modelo relacional real (`users` ↔ `vehiculos` ↔ `citas`) y conectar el frontend mediante peticiones asíncronas (`fetch` + Alpine.js) para actualizar la interfaz al instante.

| ID | Tarea | Capa | Artefacto / Evidencia en Código | Estado |
| :--- | :--- | :--- | :--- | :--- |
| `S3-01` | Crear tabla relacional `vehiculos` con llave foránea `user_id` (`cascadeOnDelete`), kilometraje y salud | Base de Datos | `database/migrations/2026_12_06_164500_create_vehiculos_table.php` | ✅ Hecho |
| `S3-02` | Crear tabla relacional `citas` vinculada a `user_id` y `vehiculo_id`, código único, fecha, turno y estatus | Base de Datos | `database/migrations/2026_12_06_164501_create_citas_table.php` | ✅ Hecho |
| `S3-03` | Implementar modelos `Vehiculo` y `Cita` con relaciones `BelongsTo` / `HasMany` y relaciones en `User` | Modelos | `app/Models/Vehiculo.php`, `app/Models/Cita.php`, `app/Models/User.php` | ✅ Hecho |
| `S3-04` | Implementar `DashboardController`, `VehiculoController` y `CitaController` (creación, consulta y cancelación) | Controladores | `app/Http/Controllers/DashboardController.php`, `VehiculoController.php`, `CitaController.php` | ✅ Hecho |
| `S3-05` | Sincronizar creación/edición de vehículo principal desde Registro y Perfil | Controladores | `RegisteredUserController.php`, `ProfileController.php` | ✅ Hecho |
| `S3-06` | Definir rutas protegidas y ruta pública para agendamiento (`/citas/publica`) | Rutas | `routes/web.php` | ✅ Hecho |
| `S3-07` | Conectar Dashboard y Landing Page con `fetch()` para reflejar citas, edición de unidad y KPIs sin recargar | Frontend | `resources/views/dashboard.blade.php`, `resources/views/welcome.blade.php` | ✅ Hecho |

---

### Fase 5 (Sprint 4): Telemetría Preventiva, Colores Dinámicos y Reposición Selectiva
**Objetivo del Sprint:** Refinar la lógica de mantenimiento preventivo según uso real: sumar kilómetros al odómetro, colorear estados por porcentaje de vida útil, reflejar el color del vehículo y permitir reposiciones selectivas registradas en el historial.

| ID | Tarea | Capa | Artefacto / Evidencia en Código | Estado |
| :--- | :--- | :--- | :--- | :--- |
| `S4-01` | Convertir actualizador de odómetro en sumador incremental (`kilometraje + kilometros`) | Backend / UI | `VehiculoController::updateKilometraje`, `dashboard.blade.php` | ✅ Hecho |
| `S4-02` | Añadir columna JSON `componentes_estado` en `vehiculos` para trazabilidad independiente por pieza | Base de Datos | `database/migrations/2026_12_06_170500_add_componentes_estado_to_vehiculos_table.php` | ✅ Hecho |
| `S4-03` | Implementar cálculo individual por componente (`aceite`, `frenos`, `coolant`, `alineacion`, `bateria`, `filtros`) | Modelo | `Vehiculo::calcularIndicadores()` | ✅ Hecho |
| `S4-04` | Construir panel de **Reposición Selectiva** (selección de componentes + porcentaje `1%–100%`) y registro automático como `Reposición` en `citas` | Backend / UI | `VehiculoController::registrarReposicion`, `dashboard.blade.php` | ✅ Hecho |
| `S4-05` | Corregir aislamiento de línea base para que al reponer un componente no se alteren los no seleccionados | Backend | `VehiculoController::registrarReposicion` | ✅ Hecho |
| `S4-06` | Aplicar escala dinámica de colores por porcentaje (`>=75%` verde, `<75%` azul, `<55%` amarillo, `<35%` naranja, `<15%` rojo) | Frontend | `badgeColor()`, `barColor()`, `textColor()`, `estadoTexto()` en `dashboard.blade.php` | ✅ Hecho |
| `S4-07` | Vincular dinámicamente el color del bloque del ícono del vehículo (`🚗`) al campo `color` de la unidad | Frontend | `colorVehiculoHex()` en `dashboard.blade.php` | ✅ Hecho |

---

### Fase 6: Validación, Control de Calidad (QA) y Cierre
**Objetivo:** Verificar la integridad de base de datos, compilación de recursos y correcto funcionamiento de rutas y plantillas.

| ID | Actividad de Verificación | Comando / Método Aplicado | Resultado |
| :--- | :--- | :--- | :--- |
| `QA-01` | Ejecución de migraciones relacionales en MySQL | `php artisan migrate --force` | ✅ Todas las migraciones aplicadas (`DONE`) |
| `QA-02` | Verificación de mapa de rutas del sistema | `php artisan route:list --except-vendor` | ✅ 25 rutas registradas y enlazadas |
| `QA-03` | Compilación de CSS y JS de producción (Tailwind + Alpine) | `npm.cmd run build` (Vite) | ✅ Build exitoso sin errores |
| `QA-04` | Compilación y validación de plantillas Blade | `php artisan view:clear` + `php artisan view:cache` | ✅ Vistas cacheadas correctamente |
| `QA-05` | Verificación de sintaxis PHP tras corrección final | `php -l app/Http/Controllers/VehiculoController.php` | ✅ Sin errores de sintaxis |

---

## 5. Matriz de Trazabilidad (Corroboración de Implementación)

La siguiente matriz vincula los requerimientos clave del proyecto con su evidencia directa en el código fuente:

| Requerimiento Funcional | Tablas / Migraciones | Lógica de Backend | Interfaz de Usuario |
| :--- | :--- | :--- | :--- |
| **Registro y Perfil con datos de conductor y vehículo** | `users` (`2026_11_22_192500_...`) | `RegisteredUserController`, `ProfileController`, `ProfileUpdateRequest` | `auth/register.blade.php`, `profile/partials/update-profile-information-form.blade.php` |
| **Gestión relacional de Vehículos y Dueño** | `vehiculos` (`2026_12_06_164500_...`, `2026_12_06_170500_...`) | `Vehiculo.php`, `User.php`, `VehiculoController.php` | `dashboard.blade.php` (Tarjeta de Vida Vehicular + editor de unidad) |
| **Agendamiento relacional de Citas (público y privado)** | `citas` (`2026_12_06_164501_...`) | `Cita.php`, `CitaController.php` (`store`, `storePublic`, `cancelar`) | `welcome.blade.php` (`#agendar`), `dashboard.blade.php` (`#agendar-cita`, `#historial-citas`) |
| **Odómetro incremental, colores por porcentaje y reposición selectiva** | `vehiculos.kilometraje`, `vehiculos.componentes_estado`, `citas` | `Vehiculo::calcularIndicadores()`, `VehiculoController::updateKilometraje()`, `registrarReposicion()` | `dashboard.blade.php` (Sumador `+ Sumar Km`, Panel de Reposición Selectiva, KPIs y 6 tarjetas) |

---

## 6. Conclusión

La aplicación de **Scrumban** permitió ejecutar el proyecto de manera ordenada pese a desarrollarse en paralelo con otros sistemas. La combinación de **sprints cortos** (orientados a entregables concretos por capa funcional) y **tablas de tareas con límites WIP** aseguró continuidad entre sesiones de trabajo, trazabilidad completa desde la base de datos hasta la interfaz en tiempo real, y capacidad de respuesta ágil ante nuevos requerimientos del cliente.
