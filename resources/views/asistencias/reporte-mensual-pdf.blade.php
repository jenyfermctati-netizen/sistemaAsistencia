<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte mensual de asistencia</title>
    <style>
        @page { margin: 32pt 34pt; }
        body { color: #172b3b; font-family: "DejaVu Sans", sans-serif; font-size: 9pt; line-height: 1.25; }
        .new-page { page-break-before: always; }
        .masthead { margin-bottom: 15pt; padding-bottom: 9pt; border-bottom: 2pt solid #24556b; }
        .eyebrow { margin: 0 0 4pt; color: #24556b; font-size: 8pt; font-weight: bold; text-transform: uppercase; }
        h1 { margin: 0 0 5pt; font-size: 18pt; line-height: 1.15; }
        .meta { margin: 3pt 0 0; color: #3e5362; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border-bottom: 0.6pt solid #d3dfe7; padding: 4pt 5pt; text-align: left; vertical-align: middle; }
        th { background: #24556b; color: white; font-size: 8.5pt; }
        .banded tr:nth-child(even) td { background: #f0f6f9; }
        .hours, .amount { text-align: right; white-space: nowrap; }
        .time { text-align: center; white-space: nowrap; }
        .worker .masthead { margin-bottom: 11pt; }
        .daily th { padding: 3pt 5pt; }
        .daily td { padding: 1.6pt 5pt; font-size: 8.5pt; line-height: 1.05; }
        .daily .date { width: 9%; }
        .daily .status { width: 24%; }
        .daily .mark { width: 10%; }
        .total td { padding-top: 6pt; padding-bottom: 6pt; background: #dceaf1; font-weight: bold; }
        .empty { padding: 12pt 5pt; color: #3e5362; }
        a { color: #164d65; text-decoration: underline; }
    </style>
</head>
<body>
    @php
        $importe = fn ($monto) => number_format($monto, 2, '.', '');
        $marca = fn ($hora) => $hora === '—' ? '-' : $hora;
    @endphp

    @foreach ($meses as $mes)
        @php
            $periodo = $mes['desde']->format('d/m/Y').' al '.$mes['hasta']->format('d/m/Y');
            $claveMes = $mes['desde']->format('Ym');
        @endphp
        <section @class(['new-page' => !$loop->first])>
            <div class="masthead">
                <p class="eyebrow">Resumen mensual de asistencia</p>
                <h1>{{ ucfirst($mes['titulo']) }}</h1>
                <p class="meta">{{ $periodo }} · {{ trans_choice('{1} :count trabajador|[0,*] :count trabajadores', $mes['empleados']->count()) }}</p>
            </div>

            <table>
                <thead>
                    <tr><th>Trabajador</th><th>DNI</th><th>Área</th><th class="hours">Horas trabajadas</th><th class="amount">Pasajes (S/)</th></tr>
                </thead>
                <tbody class="banded">
                    @forelse ($mes['empleados'] as $empleado)
                        <tr>
                            <td><a href="#asistencia-{{ $claveMes }}-{{ $loop->iteration }}">{{ $empleado['nombre'] }}</a></td>
                            <td>{{ $empleado['dni'] }}</td>
                            <td>{{ $marca($empleado['area']) }}</td>
                            <td class="hours">{{ $empleado['total_horas'] }}</td>
                            <td class="amount">{{ $empleado['tipo_vinculo'] === 'LOCADOR' ? $importe($empleado['total_pasaje']) : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="5">No hay trabajadores en el alcance del reporte.</td></tr>
                    @endforelse
                </tbody>
                <tbody>
                    <tr class="total">
                        <td colspan="3">Total general del mes</td>
                        <td class="hours">{{ $mes['total_general_horas'] }}</td>
                        <td class="amount">{{ $mes['hay_locadores'] ? $importe($mes['total_general_pasaje']) : '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        @foreach ($mes['empleados'] as $empleado)
            <section class="new-page worker" id="asistencia-{{ $claveMes }}-{{ $loop->iteration }}">
                <div class="masthead">
                    <p class="eyebrow">Detalle mensual de asistencia</p>
                    <h1>{{ $empleado['nombre'] }}</h1>
                    <p class="meta">DNI {{ $empleado['dni'] }} · Área {{ $marca($empleado['area']) }}</p>
                    <p class="meta">{{ $periodo }}</p>
                </div>

                <table class="daily">
                    <thead>
                        <tr>
                            <th rowspan="2" class="date">Fecha</th>
                            <th rowspan="2" class="status">Estado</th>
                            <th colspan="2" class="time">Mañana</th>
                            <th colspan="2" class="time">Tarde</th>
                            <th rowspan="2" class="hours">Horas</th>
                            <th rowspan="2" class="amount">Pasajes (S/)</th>
                        </tr>
                        <tr>
                            <th class="time mark">Entrada</th><th class="time mark">Salida</th>
                            <th class="time mark">Entrada</th><th class="time mark">Salida</th>
                        </tr>
                    </thead>
                    <tbody class="banded">
                        @foreach ($empleado['dias'] as $dia)
                            @continue(!$dia['dentro_periodo'])
                            <tr>
                                <td>{{ $dia['fecha'] }}</td>
                                <td>{{ $dia['estado'] ?: '-' }}</td>
                                <td class="time">{{ $marca($dia['entrada_manana_general']) }}</td>
                                <td class="time">{{ $marca($dia['salida_manana_general']) }}</td>
                                <td class="time">{{ $marca($dia['entrada_tarde_general']) }}</td>
                                <td class="time">{{ $marca($dia['salida_tarde_general']) }}</td>
                                <td class="hours">{{ $dia['tiene_asistencia'] ? $dia['trabajado'] : '-' }}</td>
                                <td class="amount">{{ $dia['pasaje'] !== null && $dia['tiene_asistencia'] ? $importe($dia['pasaje']) : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tbody>
                        <tr class="total">
                            <td colspan="6">Total del trabajador</td>
                            <td class="hours">{{ $empleado['total_horas'] }}</td>
                            <td class="amount">{{ $empleado['tipo_vinculo'] === 'LOCADOR' ? $importe($empleado['total_pasaje']) : '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </section>
        @endforeach
    @endforeach
</body>
</html>
