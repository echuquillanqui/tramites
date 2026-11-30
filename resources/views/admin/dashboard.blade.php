<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Analítica | Trámites más claros</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
        rel="stylesheet">
    <script src="/js/chart.umd.js"></script>
    <style>
        :root {
            --forest: #104b3b;
            --forest2: #0b392f;
            --green: #28875d;
            --lime: #badb70;
            --ink: #20352f;
            --muted: #788781;
            --line: #e5eae5;
            --paper: #f6f8f5;
            --white: #fff;
            --shadow: 0 8px 25px #193e2d0c
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font: 14px 'DM Sans', sans-serif
        }

        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 244px 1fr
        }

        .side {
            background: var(--forest2);
            color: #fff;
            padding: 25px 17px;
            display: flex;
            flex-direction: column
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
            font: 800 13px Manrope, sans-serif;
            line-height: 1.4
        }

        .mark {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #c7e578;
            color: var(--forest);
            font-size: 20px
        }

        .side-label {
            padding: 10px;
            color: #9bb7a9;
            text-transform: uppercase;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.4px
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px;
            border-radius: 9px;
            text-decoration: none;
            color: #dce9e1;
            font-size: 12px;
            margin: 2px 0
        }

        .nav.active,
        .nav:hover {
            background: #ffffff18;
            color: #e2f4ae
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 15px
        }

        .side-bottom {
            margin-top: auto;
            padding: 15px 8px 0;
            border-top: 1px solid #ffffff20;
            color: #a9c0b3;
            font-size: 10px;
            line-height: 1.6
        }

        .side-bottom button {
            display: block;
            background: none;
            border: 0;
            color: #fff;
            padding: 12px 0 0;
            font-weight: 700
        }

        .main {
            min-width: 0
        }

        .header {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 33px
        }

        .header small {
            color: var(--muted);
            font-size: 11px
        }

        .header strong {
            font: 800 14px Manrope;
            color: var(--forest)
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            font-weight: 700
        }

        .avatar {
            width: 31px;
            height: 31px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e9f2e4;
            color: var(--forest)
        }

        .content {
            padding: 28px 33px 48px;
            max-width: 1500px;
            margin: auto
        }

        .title-row {
            display: flex;
            justify-content: space-between;
            align-items: start;
            gap: 20px;
            margin-bottom: 20px
        }

        .title-row h1 {
            font: 800 25px Manrope;
            color: var(--forest);
            margin: 0 0 6px
        }

        .title-row p {
            font-size: 12px;
            color: var(--muted);
            margin: 0
        }

        .filters {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 8px;
            background: #fff;
            border: 1px solid var(--line);
            padding: 13px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-bottom: 17px
        }

        .filter {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 9px;
            color: var(--muted);
            font-weight: 700
        }

        .filter select,
        .filter input {
            height: 34px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #fff;
            padding: 0 9px;
            color: var(--ink);
            font: 11px 'DM Sans';
            min-width: 110px
        }

        .filter input {
            min-width: 125px
        }

        .button {
            height: 35px;
            border: 0;
            border-radius: 7px;
            background: var(--forest);
            color: #fff;
            padding: 0 13px;
            font-weight: 700;
            font-size: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center
        }

        .button.ghost {
            background: #edf4ea;
            color: var(--forest)
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-bottom: 15px
        }

        .stat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px;
            box-shadow: var(--shadow);
            min-width: 0
        }

        .stat-label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 700;
            line-height: 1.3;
            min-height: 24px
        }

        .stat-value {
            font: 800 23px Manrope;
            color: var(--forest);
            margin-top: 8px
        }

        .stat-foot {
            color: #87948d;
            font-size: 9px;
            margin-top: 5px
        }

        .grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 14px;
            margin-bottom: 14px
        }

        .grid.equal {
            grid-template-columns: 1fr 1fr
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 16px;
            box-shadow: var(--shadow);
            min-width: 0
        }

        .panel h2 {
            font: 800 13px Manrope;
            color: var(--forest);
            margin: 0 0 3px
        }

        .panel .sub {
            font-size: 10px;
            color: var(--muted);
            margin: 0 0 13px
        }

        .chart-box {
            height: 320px;
            position: relative
        }

        .chart-box.short {
            height: 260px
        }

        .empty {
            display: none;
            position: absolute;
            inset: 0;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #89968f;
            font-size: 11px;
            background: #ffffffde
        }

        .chart-box.is-empty .empty {
            display: flex
        }

        .tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin: 8px 0 14px
        }

        .tab {
            border: 1px solid var(--line);
            background: #fff;
            color: #62736c;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 10px;
            font-weight: 700
        }

        .tab.active {
            background: var(--forest);
            color: #fff;
            border-color: var(--forest)
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px
        }

        .detail {
            padding: 11px;
            background: #f6f8f5;
            border-radius: 8px
        }

        .detail span {
            display: block;
            color: var(--muted);
            font-size: 9px
        }

        .detail strong {
            display: block;
            color: var(--forest);
            font: 800 17px Manrope;
            margin-top: 6px
        }

        .detail small {
            font-size: 9px;
            color: #87948d
        }

        .funnel {
            display: grid;
            gap: 7px
        }

        .funnel-row {
            display: grid;
            grid-template-columns: 130px 1fr 40px;
            gap: 8px;
            align-items: center;
            font-size: 10px;
            color: #586b62
        }

        .funnel-bar {
            height: 11px;
            border-radius: 8px;
            background: #eaf0e8;
            overflow: hidden
        }

        .funnel-bar span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #25845c, #b4d76d);
            border-radius: 8px
        }

        .funnel strong {
            font-size: 10px;
            color: var(--forest);
            text-align: right
        }

        .table-wrap {
            overflow: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px
        }

        th {
            text-align: left;
            color: #718078;
            font-size: 9px;
            padding: 9px 7px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap
        }

        td {
            padding: 9px 7px;
            border-bottom: 1px solid #f0f2ef;
            color: #485b52;
            white-space: nowrap
        }

        .badge {
            display: inline-block;
            border-radius: 20px;
            background: #edf4e9;
            color: var(--forest);
            padding: 4px 7px;
            font-size: 9px
        }

        .muted {
            color: var(--muted)
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            font-size: 10px;
            color: var(--muted)
        }

        .pagination button {
            border: 1px solid var(--line);
            background: #fff;
            padding: 6px 9px;
            border-radius: 6px;
            color: var(--forest)
        }

        .note {
            border: 1px solid #ebdfc8;
            background: #fff8ea;
            color: #725e3d;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 10px;
            line-height: 1.5;
            margin-bottom: 14px
        }

        .eval {
            font-size: 10px;
            color: #63746c;
            line-height: 1.6
        }

        .eval strong {
            color: var(--forest)
        }

        .error {
            display: none;
            color: #a54335;
            background: #fff0ed;
            padding: 9px;
            border-radius: 7px;
            font-size: 10px;
            margin-bottom: 10px
        }

        @media(max-width:1200px) {
            .cards {
                grid-template-columns: repeat(4, 1fr)
            }
        }

        @media(max-width:850px) {
            .shell {
                grid-template-columns: 66px 1fr
            }

            .side {
                padding: 20px 8px
            }

            .brand {
                padding: 0 5px 25px
            }

            .brand span:last-child,
            .side-label,
            .nav-text,
            .side-bottom {
                display: none
            }

            .nav {
                justify-content: center;
                padding: 12px
            }

            .header {
                padding: 0 18px
            }

            .content {
                padding: 22px 18px
            }

            .grid,
            .grid.equal {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:540px) {
            .shell {
                grid-template-columns: 1fr
            }

            .side {
                display: none
            }

            .header {
                height: 62px
            }

            .content {
                padding: 18px 12px
            }

            .title-row {
                display: block
            }

            .title-row .button {
                margin-top: 13px
            }

            .cards {
                grid-template-columns: repeat(2, 1fr)
            }

            .stat:last-child {
                grid-column: span 2
            }

            .filters {
                gap: 7px
            }

            .filter select {
                min-width: 100px
            }

            .detail-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .funnel-row {
                grid-template-columns: 95px 1fr 32px
            }

            .chart-box {
                height: 240px
            }
        }
    </style>
    <style>
        .survey-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px
        }

        .survey-score {
            text-align: right;
            color: var(--muted);
            font-size: 10px
        }

        .survey-score strong {
            display: block;
            color: var(--forest);
            font: 800 24px Manrope
        }

        .survey-source {
            margin-top: 4px
        }

        .survey-bars {
            display: grid;
            gap: 8px;
            max-width: 560px;
            margin: 12px 0 18px
        }

        .survey-row {
            display: grid;
            grid-template-columns: 84px 1fr 35px;
            gap: 9px;
            align-items: center;
            font-size: 10px;
            color: #586b62
        }

        .survey-bar {
            height: 12px;
            background: #eaf0e8;
            border-radius: 8px;
            overflow: hidden
        }

        .survey-bar span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #25845c, #badb70);
            border-radius: 8px
        }

        .survey-row strong {
            text-align: right;
            color: var(--forest)
        }

        .survey-stars-text {
            color: #d99d28;
            letter-spacing: 1px
        }
    </style>
</head>

<body>
    <div class="shell">
        <aside class="side">
            <div class="brand"><span class="mark">⌂</span><span>TRÁMITES MÁS CLAROS<br>PERSONAS MÁS AUTÓNOMAS</span>
            </div>
            <div class="side-label">Analítica</div><a class="nav active" href="#resumen"><span
                    class="nav-icon">▦</span><span class="nav-text">Resumen general</span></a><a class="nav"
                href="#casos"><span class="nav-icon">◫</span><span class="nav-text">Casos de vivienda</span></a><a
                class="nav" href="#satisfaccion"><span class="nav-icon">★</span><span
                    class="nav-text">Satisfacción</span></a><a class="nav" href="#comportamiento"><span
                    class="nav-icon">◷</span><span class="nav-text">Comportamiento</span></a><a class="nav"
                href="#embudo"><span class="nav-icon">▽</span><span class="nav-text">Embudo de navegación</span></a><a
                class="nav" href="#eventos"><span class="nav-icon">☷</span><span
                    class="nav-text">Interacciones</span></a>
            <div class="side-bottom">Huancayo, Perú<br>Datos anónimos del prototipo<form method="POST"
                    action="{{ route('logout') }}">@csrf<button type="submit">Cerrar sesión ↗</button></form>
            </div>
        </aside>
        <main class="main">
            <header class="header">
                <div><strong>Panel de analítica</strong><br><small>Trámites más claros, personas más autónomas</small>
                </div>
                <div class="admin"><span
                        class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>{{ auth()->user()->name }}
                </div>
            </header>
            <div class="content" id="resumen">
                <div class="title-row">
                    <div style="display:flex;gap:7px;flex-wrap:wrap"><a class="button ghost" id="exportLink"
                            href="{{ route('admin.export') }}">↓ Interacciones CSV</a><a class="button ghost"
                            id="summaryExportLink" href="{{ route('admin.export.report', 'summary') }}">↓ Resumen
                            CSV</a><a class="button ghost" id="casesExportLink"
                            href="{{ route('admin.export.report', 'cases') }}">↓ Casos CSV</a></div>
                </div>

                <div class="error" id="errorBox"></div>
                <div class="filters"><label class="filter">Periodo<select id="period">
                            <option value="since_nov_13" selected>27 nov. – 3 dic.</option>
                            <option value="today">Hoy</option>
                            <option value="7d">Últimos 7 días</option>
                            <option value="30d">Últimos 30 días</option>
                            <option value="90d">Últimos 90 días</option>
                            <option value="this_month">Este mes</option>
                            <option value="last_month">Mes anterior</option>
                            <option value="custom">Rango personalizado</option>
                        </select></label><label class="filter custom-date" hidden>Desde<input type="date"
                            id="from"></label><label class="filter custom-date" hidden>Hasta<input type="date"
                            id="to"></label><label class="filter">Caso<select id="caseFilter">
                            <option value="">Todos los casos</option>
                            @foreach ($cases as $case)
                                <option value="{{ $case->slug }}">{{ $case->title }}</option>
                            @endforeach
                        </select>
                    </label><label class="filter">Dispositivo<select id="device">
                            <option value="">Todos</option>
                            <option value="desktop">Computadora</option>
                            <option value="mobile">Celular</option>
                            <option value="tablet">Tableta</option>
                            <option value="other">Otro</option>
                        </select></label><button class="button" id="apply">Aplicar filtros</button><span
                        id="lastUpdated" class="muted" aria-live="polite">Actualizando…</span></div>
                <section class="cards">
                    <article class="stat">
                        <div class="stat-label">Visitas a la página</div>
                        <div class="stat-value" data-card="visits">0</div>
                        <div class="stat-foot">Cargas únicas de página</div>
                    </article>
                    <article class="stat">
                        <div class="stat-label">Visitantes únicos estimados</div>
                        <div class="stat-value" data-card="unique">0</div>
                        <div class="stat-foot">Sesiones anónimas con actividad</div>
                    </article>
                    <article class="stat">
                        <div class="stat-label">Sesiones registradas</div>
                        <div class="stat-value" data-card="sessions">0</div>
                        <div class="stat-foot">Inicios de navegación</div>
                    </article>
                    <article class="stat">
                        <div class="stat-label">Visualizaciones de casos</div>
                        <div class="stat-value" data-card="cases">0</div>
                        <div class="stat-foot">Paneles de caso abiertos</div>
                    </article>
                    <article class="stat">
                        <div class="stat-label">Interacciones totales</div>
                        <div class="stat-value" data-card="interactions">0</div>
                        <div class="stat-foot">Eventos almacenados</div>
                    </article>
                    <article class="stat">
                        <div class="stat-label">Finalización de listas</div>
                        <div class="stat-value" data-card="checklist_rate">0%</div>
                        <div class="stat-foot">Sesiones completadas / iniciadas</div>
                    </article>
                    <article class="stat">
                        <div class="stat-label">Tiempo promedio observado</div>
                        <div class="stat-value" data-card="avg_seconds">0s</div>
                        <div class="stat-foot">Duración de interacciones medida al salir</div>
                    </article>
                </section>
                <section class="panel" id="satisfaccion" style="margin-bottom:14px">
                    <div class="survey-head">
                        <div>
                            <h2>Encuesta de satisfacción</h2>
                            <p class="sub">Calificación por estrella, separada por apoyo familiar · escala de 1 a 5</p>
                            <button class="button ghost" id="exportSatisfactionChart" type="button" disabled>Descargar gráfica PNG</button>
                        </div>
                        <div class="survey-score"><strong id="surveyAverage">—</strong>
                            <div id="surveyCount">respuestas</div>
                            <div class="survey-source" id="surveySource">Datos estadisticos</div>
                        </div>
                    </div>
                    <div class="chart-box short" id="satisfactionBox"><canvas id="satisfactionChart"></canvas>
                        <div class="empty">Aún no hay respuestas de satisfacción para estos filtros.</div>
                    </div>
                    <div class="survey-head" style="margin-top:22px">
                        <div>
                            <h2>Registro familiar y apoyo a adultos mayores</h2>
                            <p class="sub">Registros de familiares menores de 60 que ayudaron y adultos mayores de 60 o más que recibieron ayuda.</p>
                        </div>
                        <button class="button ghost" id="exportFamilySupportChart" type="button" disabled>Descargar gráfica PNG</button>
                    </div>
                    <div class="chart-box short" id="familySupportBox"><canvas id="familySupportChart"></canvas>
                        <div class="empty">Aún no hay respuestas de satisfacción para estos filtros.</div>
                    </div>
                    <h2 style="margin-top:18px">Personas que respondieron</h2>
                    <p class="sub">Nombre, edad, caso y calificación.</p>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha de respuesta</th>
                                    <th>Nombre</th>
                                    <th>Edad</th>
                                    <th>Apoyo familiar</th>
                                    <th>Caso</th>
                                    <th>Calificación</th>
                                </tr>
                            </thead>
                            <tbody id="surveyRows">
                                <tr>
                                    <td colspan="6" class="muted">Todavía no hay respuestas.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination"><span id="surveyPageInfo">Sin registros</span>
                        <div><button id="surveyPrevPage">Anterior</button> <button
                                id="surveyNextPage">Siguiente</button></div>
                    </div>
                </section>
                <section class="grid">
                    <article class="panel">
                        <div style="display:flex;justify-content:space-between;align-items:start;gap:10px">
                            <div>
                                <h2>Visitas y sesiones</h2>
                                <p class="sub">Serie del periodo seleccionado</p>
                            </div><label class="filter">Agrupar<select id="granularity">
                                    <option value="day">Por día</option>
                                    <option value="week">Por semana</option>
                                    <option value="month">Por mes</option>
                                </select></label>
                        </div>
                        <div class="chart-box" id="trendBox"><canvas id="trendChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.<br>Comienza las pruebas del prototipo
                                para ver actividad.</div>
                        </div>
                    </article>
                    <article class="panel">
                        <h2>Comparación de los cuatro casos</h2>
                        <p class="sub">Sesiones únicas que abrieron cada caso</p>
                        <div class="chart-box" id="caseBox"><canvas id="caseChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.</div>
                        </div>
                    </article>
                </section>
                <section class="panel" id="casos" style="margin-bottom:14px">
                    <h2>Análisis por caso</h2>
                    <p class="sub">Interés, requisitos, pasos, listas y tiempo de consulta</p>
                    <div class="tabs" id="caseTabs">
                        @foreach ($cases as $case)
                            <button class="tab{{ $loop->first ? ' active' : '' }}"
                                data-case="{{ $case->slug }}">Caso {{ $loop->iteration }}</button>
                        @endforeach
                    </div>
                    <div class="detail-grid" id="caseDetails"></div>
                    <div class="chart-box short" id="caseTrendBox" style="margin-top:15px"><canvas
                            id="caseTrendChart"></canvas>
                        <div class="empty">Aún no hay datos suficientes para este caso.</div>
                    </div>
                </section>
                <section class="grid equal" id="comportamiento">
                    <article class="panel">
                        <h2>Dispositivos y navegadores</h2>
                        <p class="sub">Distribución de eventos en el periodo</p>
                        <div class="chart-box short" id="deviceBox"><canvas id="deviceChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.</div>
                        </div>
                    </article>
                    <article class="panel">
                        <h2>Acciones más frecuentes</h2>
                        <p class="sub">Eventos registrados por categoría</p>
                        <div class="chart-box short" id="actionBox"><canvas id="actionChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.</div>
                        </div>
                    </article>
                </section>
                <section class="grid equal" id="embudo">
                    <article class="panel">
                        <h2>Embudo de navegación</h2>
                        <p class="sub">Sesiones únicas que llegaron a cada etapa</p>
                        <div class="funnel" id="funnel"></div>
                    </article>
                    <article class="panel">
                        <h2>Actividad por hora</h2>
                        <p class="sub">Eventos según hora local del servidor · America/Lima</p>
                        <div class="chart-box short" id="hourBox"><canvas id="hourChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.</div>
                        </div>
                    </article>
                </section>
                <section class="grid equal" id="dias">
                    <article class="panel">
                        <h2>Días de mayor actividad</h2>
                        <p class="sub">Distribución semanal de eventos</p>
                        <div class="chart-box short" id="weekdayBox"><canvas id="weekdayChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.</div>
                        </div>
                    </article>
                    <article class="panel">
                        <h2>Páginas más visitadas</h2>
                        <p class="sub">Rutas del prototipo con mayor actividad</p>
                        <div class="chart-box short" id="pagesBox"><canvas id="pagesChart"></canvas>
                            <div class="empty">Aún no hay datos suficientes.</div>
                        </div>
                    </article>
                </section>
                <section class="panel" id="eventos">
                    <h2>Detalle de interacciones</h2>
                    <p class="sub">Eventos recientes dentro de los filtros seleccionados. No contiene nombres, DNI
                        ni identificadores de visitante.</p>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha y hora</th>
                                    <th>Evento</th>
                                    <th>Caso</th>
                                    <th>Calificación</th>
                                    <th>Página</th>
                                    <th>Dispositivo</th>
                                    <th>Navegador</th>
                                    <th>Duración</th>
                                </tr>
                            </thead>
                            <tbody id="eventRows"></tbody>
                        </table>
                    </div>
                    <div class="pagination"><span id="pageInfo">Sin registros</span>
                        <div><button id="prevPage">Anterior</button> <button id="nextPage">Siguiente</button></div>
                    </div>
                </section>
                <section class="panel" style="margin-top:14px">
                    <h2>Evaluación del prototipo</h2>
                    <p class="sub">Indicadores de desempeño del recorrido</p>
                    <div class="eval"><strong>Interés:</strong> casos con más vistas y selecciones.
                        <strong>Consulta:</strong> aperturas de requisitos y pasos. <strong>Abandono:</strong>
                        diferencias entre etapas consecutivas del embudo. <strong>Autonomía observada:</strong> uso y
                        finalización de listas como señal de interacción, no como prueba de comprensión.
                        <strong>Siguiente validación:</strong> encuesta anónima y voluntaria de facilidad y comprensión.
                    </div>
                </section>
            </div>
        </main>
    </div>
    <script>
        window.dashboardConfig = {
            dataUrl: @json(route('admin.analytics')),
            exportUrl: @json(route('admin.export')),
            summaryExportUrl: @json(route('admin.export.report', 'summary')),
            casesExportUrl: @json(route('admin.export.report', 'cases'))
        };
    </script>
    <script src="{{ asset('js/admin-dashboard.js') }}?v={{ filemtime(public_path('js/admin-dashboard.js')) }}"></script>
</body>

</html>
