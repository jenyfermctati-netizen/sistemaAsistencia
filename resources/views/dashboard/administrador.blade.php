<section class="dashboard-metrics" aria-label="Resumen del día">
    <a class="dashboard-metric dashboard-metric--petrol" href="{{ route('trabajadores.index') }}" aria-label="Ver trabajadores activos">
        <span class="dashboard-metric__icon"><x-ui-icon name="users" /></span>
        <span class="dashboard-metric__label">Equipo activo</span>
        <strong class="dashboard-metric__value">{{ $metrics['trabajadores'] }}</strong>
        <span class="dashboard-metric__caption">trabajadores en {{ $metrics['areas'] }} áreas</span>
    </a>

    <a class="dashboard-metric dashboard-metric--blue" href="{{ route('asistencias.index', ['fecha_desde' => today()->toDateString(), 'fecha_hasta' => today()->toDateString()]) }}" aria-label="Ver asistencias de hoy">
        <span class="dashboard-metric__icon"><x-ui-icon name="attendance" /></span>
        <span class="dashboard-metric__label">Asistencias de hoy</span>
        <strong class="dashboard-metric__value">{{ $metrics['asistencias'] }}</strong>
        <span class="dashboard-metric__caption">{{ $metrics['puntuales'] }} registros puntuales</span>
    </a>

    <a class="dashboard-metric dashboard-metric--sand" href="{{ route('asistencias.index', ['fecha_desde' => today()->toDateString(), 'fecha_hasta' => today()->toDateString(), 'estado' => 'TARDANZA']) }}" aria-label="Ver tardanzas de hoy">
        <span class="dashboard-metric__icon"><x-ui-icon name="alert" /></span>
        <span class="dashboard-metric__label">Tardanzas de hoy</span>
        <strong class="dashboard-metric__value">{{ $metrics['tardanzas'] }}</strong>
        <span class="dashboard-metric__caption">requieren seguimiento</span>
    </a>

    <a class="dashboard-metric dashboard-metric--graphite" href="{{ route('marcaciones.index', ['fecha_desde' => today()->toDateString(), 'fecha_hasta' => today()->toDateString(), 'estado' => 'ACTIVA']) }}" aria-label="Ver marcaciones válidas de hoy">
        <span class="dashboard-metric__icon"><x-ui-icon name="clock" /></span>
        <span class="dashboard-metric__label">Marcaciones</span>
        <strong class="dashboard-metric__value">{{ $metrics['marcaciones'] }}</strong>
        <span class="dashboard-metric__caption">entradas y salidas válidas</span>
    </a>
</section>


<div id="dashboardChartData" hidden aria-hidden="true">
    @foreach($areasResumen as $area)
        <span
            data-name="{{ $area->nombre }}"
            data-coverage="{{ $area->cobertura }}"
            data-present="{{ $area->puntuales_hoy }}"
            data-late="{{ $area->tardanzas_hoy }}"
            data-absent="{{ $area->sin_asistencia_hoy }}"
            data-justified="{{ $area->justificadas_hoy }}"
            data-processed="{{ $area->procesadas_hoy }}"
            data-pending="{{ $area->sin_procesar }}"
            data-workers="{{ $area->trabajadores_activos }}"
        ></span>
    @endforeach
</div>

<section class="dashboard-analytics" aria-label="Gráficos de asistencia">
    <article class="dashboard-panel dashboard-panel--chart">
        <div class="dashboard-panel__header">
            <div>
                <span class="dashboard-panel__eyebrow">PANORAMA ACTUAL</span>
                <h3>Distribución de asistencia de hoy</h3>
                <p class="dashboard-panel__description">Estados de los registros procesados.</p>
            </div>
        </div>
        <div class="dashboard-chart-container">
            <div id="dashboardDonut" class="dashboard-chart-host" aria-live="polite"></div>
        </div>
        <div id="dashboardDonutLegend" class="dashboard-chart-legend"></div>
    </article>
    <article class="dashboard-panel dashboard-panel--chart dashboard-panel--chart-wide">
        <div class="dashboard-panel__header">
            <div>
                <span class="dashboard-panel__eyebrow">COMPARATIVA</span>
                <h3>Estado de asistencia por área</h3>
                <p class="dashboard-panel__description">Compara visualmente los estados procesados y pendientes de cada equipo.</p>
            </div>
        </div>
        <div class="dashboard-chart-container dashboard-chart-container--wide dashboard-chart-container--stacked">
            <div id="dashboardAreasChart" class="dashboard-chart-host" data-chart-mode="stacked" aria-live="polite"></div>
        </div>
    </article>
</section>

<section class="dashboard-panel dashboard-panel--table">
    <div class="dashboard-panel__header">
        <div>
            <span class="dashboard-panel__eyebrow">ACTUALIZACIÓN RECIENTE</span>
            <h3>Marcaciones recientes</h3>
        </div>
        @php($periodoActual = now()->locale('es'))
        <form class="dashboard-attendance-export" method="GET" action="{{ route('asistencias.index') }}" aria-label="Reporte mensual de asistencia">
            <label>
                Mes
                <select name="mes" class="form-select" required>
                    @foreach (range(1, 12) as $mes)
                        <option value="{{ $mes }}" @selected((int) old('mes', $periodoActual->month) === $mes)>
                            {{ ucfirst($periodoActual->copy()->startOfYear()->month($mes)->translatedFormat('F')) }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Año
                <select name="anio" class="form-select" required>
                    @foreach (range($periodoActual->year, 2010) as $anio)
                        <option value="{{ $anio }}" @selected((int) old('anio', $periodoActual->year) === $anio)>{{ $anio }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" name="descargar" value="pdf" class="button button--secondary button--small">
                <x-ui-icon name="download" /> Descargar PDF mensual
            </button>
        </form>
    </div>
    @if ($errors->hasAny(['mes', 'anio']))
        <p class="dashboard-report__alert">{{ $errors->first('mes') ?: $errors->first('anio') }}</p>
    @endif

    @include('dashboard.partials.asistencias', ['asistencias' => $asistenciasRecientes, 'mostrarArea' => true])
</section>

