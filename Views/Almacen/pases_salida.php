<?php /* View: Almacén - Pases de Salida */ ?>
<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->
<link rel="stylesheet" href="<?= assets(); ?>/app/css/lfm-modulo.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/lfm-modulo.css'); ?>">
<link rel="stylesheet" href="<?= assets(); ?>/app/css/almacen_pases_salida.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/almacen_pases_salida.css'); ?>">


<!-- Vendor CSS Reproductor de Video -->
<link rel="stylesheet" href="<?= assets(); ?>/vendor/video-js/video-js.min.css">
<link rel="stylesheet" href="<?= assets(); ?>/vendor/plyr/plyr.css">

<!-- Header Admin 02 -->
<?php require_once("Template/header_02.php"); ?>

<!-- CONTENIDO DE VISTA -->
<section role="main" class="content-body lfm-modulo pases-page">

    <header class="page-header lfm-marca">
        <div class="lfm-marco lfm-marca-interior">
            <a class="lfm-marca-enlace" href="<?= htmlspecialchars(base_url(), ENT_QUOTES, 'UTF-8') ?>/inicio" aria-label="LFM Control, ir a Inicio">LFM Control</a>
            <span class="lfm-ruta"><?= htmlspecialchars($data['page_breadcrumb'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        </div>
    </header>

    <div class="lfm-marco">
        <div class="lfm-contenido">
            <header class="lfm-introduccion">
                <h1><?= $data['page_form_title']; ?></h1>
            </header>
            <div class="lfm-panel">
                <h2>Filtros</h2>
                <p class="lfm-secundario mb-2">Busca en todos los almacenes por folio, cliente, vendedor, proyecto, número de orden de compra del cliente, receptor o producto (clave, CCN o descripción).</p>
                <form id="formFiltrosPases" onsubmit="return false;">
                    <div class="row g-2 align-items-end">
                        <!-- Fecha Desde -->
                        <div class="col-md-3 col-sm-6">
                            <label for="txtFiltroFechaInicio" class="form-label">
                                <i class="fa-regular fa-calendar me-1 text-info"></i> Fecha Salida Desde:
                            </label>
                            <input type="date" id="txtFiltroFechaInicio" class="form-control filter-control">
                        </div>

                        <!-- Fecha Hasta -->
                        <div class="col-md-3 col-sm-6">
                            <label for="txtFiltroFechaFin" class="form-label">
                                <i class="fa-regular fa-calendar-check me-1 text-info"></i> Fecha Salida Hasta:
                            </label>
                            <input type="date" id="txtFiltroFechaFin" class="form-control filter-control">
                        </div>

                        <!-- Búsqueda combinada -->
                        <div class="col-lg-4 col-md-8 col-sm-7">
                            <label for="txtFiltroBusqueda" class="form-label">
                                <i class="fa-solid fa-magnifying-glass me-1 text-info"></i> Buscar pases de salida
                            </label>
                            <input type="text" id="txtFiltroBusqueda" class="form-control filter-control" maxlength="200" placeholder="Folio, cliente, vendedor, proyecto, OC de cliente o producto…">
                        </div>

                        <!-- Botones de Acción -->
                        <div class="col-lg-2 col-md-4 col-sm-5 d-flex gap-2">
                            <button type="button" id="btnAplicarFiltros" class="btn btn-primary lfm-btn-action lfm-btn-action--primary flex-grow-1" title="Aplicar filtros">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Filtrar
                            </button>
                            <button type="button" id="btnLimpiarFiltros" class="btn btn-outline-secondary lfm-btn-action lfm-btn-action--quiet" title="Limpiar todos los filtros">
                                <i class="fa-solid fa-rotate-left"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ======================================================== -->
            <!-- 2. TARJETAS KPI (INDICADORES CLAVE)                     -->
            <!-- ======================================================== -->
            <section id="panel_kpis">
                <p class="executive-eyebrow mb-1">Control de pases de salida</p>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <h2 class="m-0">Resumen ejecutivo</h2>
                </div>
                <div id="container_kpi_cards">
                    <article class="executive-kpi executive-kpi-open">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="vigentes" aria-controls="tablePasesSalida" aria-describedby="kpi_total_pases" aria-pressed="false">Total sin cancelados</button></h4><i class="fa-solid fa-list" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_total_pases">0</div>
                        <span class="executive-kpi-caption">Todos los motivos</span>
                    </article>
                    <article class="executive-kpi executive-kpi-soon">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="elaboracion" aria-controls="tablePasesSalida" aria-describedby="kpi_elaboracion" aria-pressed="true">En elaboración</button></h4><i class="fa-solid fa-pen" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_elaboracion">0</div>
                        <span class="executive-kpi-caption">Sin finalizar</span>
                    </article>
                    <article class="executive-kpi executive-kpi-complete">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="entregados" aria-controls="tablePasesSalida" aria-describedby="kpi_entregados" aria-pressed="false">Finalizado (firmado)</button></h4><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_entregados">0</div>
                        <span class="executive-kpi-caption">Entrega registrada</span>
                    </article>
                    <article class="executive-kpi executive-kpi-open">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="devueltos" aria-controls="tablePasesSalida" aria-describedby="kpi_devueltos" aria-pressed="false">Productos devueltos</button></h4><i class="fa-solid fa-warehouse" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_devueltos">0</div>
                        <span class="executive-kpi-caption">Retorno completo</span>
                    </article>
                    <h3 class="pase-grupo">Devoluciones pendientes por antigüedad</h3>
                    <article class="executive-kpi executive-kpi-open">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="pendientes" aria-controls="tablePasesSalida" aria-describedby="kpi_pendientes" aria-pressed="false">Por devolver</button></h4><i class="fa-solid fa-clock" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_pendientes">0</div>
                        <span class="executive-kpi-caption">Pases con retorno pendiente</span>
                    </article>
                    <article class="executive-kpi executive-kpi-complete">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="menos_15" aria-controls="tablePasesSalida" aria-describedby="kpi_menos_15" aria-pressed="false">Menos de 15 días</button></h4><i class="fa-solid fa-circle-check" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_menos_15">0</div>
                        <span class="executive-kpi-caption">En tiempo</span>
                    </article>
                    <article class="executive-kpi executive-kpi-soon">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="15_a_30" aria-controls="tablePasesSalida" aria-describedby="kpi_15_a_30" aria-pressed="false">15 a 30 días</button></h4><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_15_a_30">0</div>
                        <span class="executive-kpi-caption">Atención</span>
                    </article>
                    <article class="executive-kpi executive-kpi-late">
                        <div class="executive-kpi-top"><h4><button type="button" class="pase-kpi" data-kpi="mas_30" aria-controls="tablePasesSalida" aria-describedby="kpi_mas_30" aria-pressed="false">Más de 30 días</button></h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_mas_30">0</div>
                        <span class="executive-kpi-caption">Crítico</span>
                    </article>
                </div>
            </section>

            <!-- 3. RESUMEN Y ANÁLISIS EJECUTIVO                         -->
            <!-- ======================================================== -->
            <details class="lfm-panel" id="analisisPases">
                <summary class="d-flex align-items-center flex-wrap gap-2">
                    <span class="d-flex align-items-center flex-grow-1">
                        <i class="fa-solid fa-chart-line text-primary me-2 fs-5"></i>
                        <span class="titulo-analisis fw-bold">Análisis Ejecutivo de Pases de Salida</span></span>
                        <span class="badge bg-danger-lighten text-danger border border-danger px-3 py-1 fw-bold" id="badge_total_urgentes">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> 0 Pases Requieren Atención Inmediata
                        </span>
                    <i class="fa-solid fa-chevron-down flecha-analisis" aria-hidden="true"></i>
                </summary>
                <div class="pt-3">
                    <div class="row g-3">
                        <!-- Clientes con Mayor Cantidad de Pendientes -->
                        <div class="col-md-3 col-sm-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-primary mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-building me-1 text-secondary"></i> Clientes con Más Pendientes
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_top_clientes" style="font-size: var(--font-body);">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Vendedores con Mayor Cantidad de Pendientes -->
                        <div class="col-md-3 col-sm-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-primary mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-user-tie me-1 text-secondary"></i> Vendedores con Más Pendientes
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_top_vendedores" style="font-size: var(--font-body);">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Pases con Mayor Antigüedad (Atención Inmediata) -->
                        <div class="col-md-3 col-sm-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-danger mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-fire me-1 text-danger"></i> Mayor Antigüedad (&gt;30 días)
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_pases_criticos" style="font-size: var(--font-body);">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Motivos de Salida más Frecuentes -->
                        <div class="col-md-3 col-sm-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-primary mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-chart-pie me-1 text-secondary"></i> Motivos más Frecuentes
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_top_motivos" style="font-size: var(--font-body);">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </details>

            <!-- ======================================================== -->
            <!-- 4. LISTADO PRINCIPAL DE PASES DE SALIDA (DATATABLES)    -->
            <!-- ======================================================== -->
            <section class="lfm-panel">
                <header class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h2 class="card-title m-0">
                        <i class="fa-solid fa-list-check me-2 text-primary"></i> <?= $data['page_card_title']; ?>
                    </h2>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span id="estadoFiltroPases" class="text-break" role="status" aria-atomic="true"></span>
                        <button type="button" id="quitarFiltroAnalisis" class="btn lfm-btn-action lfm-btn-action--quiet" aria-controls="tablePasesSalida" hidden>
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i> Quitar filtro
                        </button>
                    </div>
                    <span class="lfm-secundario">Haga clic en cualquier fila para ver el detalle inferior</span>
                </header>

                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover width-full" id="tablePasesSalida">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 200px;">Opciones</th>
                                    <th class="text-center" style="width: 105px;">Folio</th>
                                    <th class="text-center" style="width: 95px;">Fecha Salida</th>
                                    <th>Proyecto</th>
                                    <th>Cliente</th>
                                    <th>Vendedor</th>
                                    <th>Motivo Salida</th>
                                    <th>Observaciones</th>
                                    <th>Almacén</th>
                                    <th>Persona Recibe</th>
                                    <th class="text-center" style="width: 110px;">Estatus</th>
                                    <th class="text-center" style="width: 125px;">Semáforo / Días</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Se carga dinámicamente vía AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ======================================================== -->
            <!-- 5. PANEL DE DETALLE DEL PASE SELECCIONADO              -->
            <!-- ======================================================== -->
            <div id="panelDetallePase" class="lfm-panel" style="display: none;">
                <div class="detail-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-file-lines me-2 fs-5 text-warning"></i>
                        <h5 class="m-0 text-white fw-bold">
                            Detalle del Pase de Salida: <span id="det_folio_title" class="badge bg-primary fs-6 ms-1">-</span>
                        </h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span id="det_semaforo_badge"></span>
                        <span id="det_estatus_badge"></span>
                        <button type="button" class="btn btn-sm btn-outline-light" onclick="cerrarPanelDetalle()" title="Cerrar panel de detalle">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <div class="pt-3">
                    <div class="row g-4">
                        <!-- Columna Izquierda: Datos Generales -->
                        <div class="col-lg-7">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">
                                    <i class="fa-solid fa-circle-info me-1"></i> Datos Generales de la Salida
                                </h6>
                                <div class="row g-2" style="font-size: var(--font-body);">
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Folio:</span>
                                        <div id="det_folio" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Fecha Salida:</span>
                                        <div id="det_fecha" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Proyecto:</span>
                                        <div id="det_proyecto" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Cliente:</span>
                                        <div id="det_cliente" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Cliente Final:</span>
                                        <div id="det_cliente_final" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Vendedor Asignado:</span>
                                        <div id="det_vendedor" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Almacén:</span>
                                        <div id="det_almacen" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Motivo de Salida:</span>
                                        <div id="det_motivo" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-12">
                                        <span class="text-muted fw-semibold">Observaciones:</span>
                                        <div id="det_observaciones" class="p-2 bg-white rounded border small text-secondary">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Control de Entrega y Firma -->
                        <div class="col-lg-5">
                            <div class="p-3 bg-light rounded border h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">
                                        <i class="fa-solid fa-signature me-1"></i> Control de Entrega y Recepción
                                    </h6>
                                    <div class="mb-2" style="font-size: var(--font-body);">
                                        <span class="text-muted fw-semibold">Persona que Recibe:</span>
                                        <div id="det_persona_recibio" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="mb-2" style="font-size: var(--font-body);">
                                        <span class="text-muted fw-semibold">Fecha y Hora de Entrega:</span>
                                        <div id="det_fecha_entrega" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="mb-2" style="font-size: var(--font-body);">
                                        <span class="text-muted fw-semibold">Usuario receptor:</span>
                                        <div id="det_usuario_recibe" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="text-muted fw-semibold d-block mb-1" style="font-size: var(--font-body);">Firma Digital Recibida:</span>
                                        <div id="det_firma_box" class="p-2 bg-white rounded border text-center">
                                            <span class="text-muted fst-italic small">Sin firma registrada</span>
                                        </div>
                                    </div>
                                </div>

                                <div id="det_btn_entregar_container" class="mt-2 text-center">
                                    <!-- Botón dinámico para registrar entrega si está pendiente -->
                                </div>
                            </div>
                        </div>

                        <!-- Partidas / Materiales del Pase -->
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="fa-solid fa-boxes-stacked me-1"></i> Materiales y Partidas de Salida
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle" id="tablePartidasDetalle">
                                    <thead class="table-secondary" style="font-size: var(--font-body);">
                                        <tr>
                                            <th class="text-center" style="width: 60px;">#</th>
                                            <th style="width: 120px;">Clave</th>
                                            <th style="width: 120px;">CCN</th>
                                            <th>Descripción del Material</th>
                                            <th class="text-center" style="width: 90px;">Cantidad</th>
                                            <th class="text-center" style="width: 80px;">Unidad</th>
                                            <th>Observaciones de Partida</th>
                                            <th>Recepción en almacén</th>
                                            <th class="text-center" style="width: 110px;">Estatus</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyPartidasDetalle" style="font-size: var(--font-body);">
                                        <!-- Se carga dinámicamente -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Evidencias y Archivos Adjuntos -->
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-primary m-0">
                                    <i class="fa-solid fa-paperclip me-1"></i> Evidencias Documentales y Multimedia (Todas las Partidas)
                                </h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btnAbrirModalEvidencias">
                                    <i class="fa-solid fa-images me-1"></i> Ver en Visor Multimedia
                                </button>
                            </div>
                            <div class="row g-2" id="containerAdjuntosDetalle">
                                <div class="col-12 text-muted fst-italic small">No hay evidencias adjuntas para este pase.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- 6. PESTAÑAS DE REPORTE GENERAL (POR CLIENTE Y VENDEDOR) -->
            <!-- ======================================================== -->
            <details class="lfm-panel" id="reportesPases">
                <summary class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-chart-column text-primary" aria-hidden="true"></i>
                    <span class="titulo-analisis fw-bold">Reportes de pases de salida por cliente y vendedor</span>
                    <i class="fa-solid fa-chevron-down flecha-analisis" aria-hidden="true"></i>
                </summary>
                <div class="lfm-tabs pt-3">
                    <ul class="nav nav-tabs" id="reportesTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-cliente" data-bs-toggle="tab" data-bs-target="#panel-reporte-cliente" type="button" role="tab" aria-selected="true">
                                <i class="fa-solid fa-users me-1 text-primary"></i> Reporte por cliente
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-vendedor" data-bs-toggle="tab" data-bs-target="#panel-reporte-vendedor" type="button" role="tab" aria-selected="false">
                                <i class="fa-solid fa-user-tie me-1 text-primary"></i> Reporte por vendedor
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="pt-3">
                    <div class="tab-content" id="reportesTabsContent">
                        <!-- Pestaña 1: Por Cliente -->
                        <div class="tab-pane fade show active" id="panel-reporte-cliente" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                <p class="text-muted m-0 small">
                                    <i class="fa-solid fa-circle-info me-1 text-info"></i> Identifique clientes con materiales pendientes y mayor antigüedad de préstamo/salida.
                                </p>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover align-middle width-full" id="tableReporteCliente">
                                    <thead>
                                        <tr>
                                            <th>Cliente</th>
                                            <th>Motivo de Salida</th>
                                            <th>Observaciones</th>
                                            <th class="text-center">Total Pases</th>
                                            <th class="text-center">Por devolver</th>
                                            <th class="text-center">En elaboración</th>
                                            <th class="text-center">Finalizado (firmado)</th>
                                            <th class="text-center">Cancelado</th>
                                            <th class="text-center">Productos devueltos</th>
                                            <th class="text-center">Días Acumulados</th>
                                            <th class="text-center">Promedio Días</th>
                                            <th class="text-center">Pases &gt; 30 Días</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: var(--font-body);">
                                        <!-- Cargado vía AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pestaña 2: Por Vendedor -->
                        <div class="tab-pane fade" id="panel-reporte-vendedor" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                <p class="text-muted m-0 small">
                                    <i class="fa-solid fa-circle-info me-1 text-info"></i> Control y seguimiento de materiales entregados o prestados por cada asesor comercial.
                                </p>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover align-middle width-full" id="tableReporteVendedor">
                                    <thead>
                                        <tr>
                                            <th>Vendedor</th>
                                            <th>Motivo de Salida</th>
                                            <th>Observaciones</th>
                                            <th class="text-center">Total Pases</th>
                                            <th class="text-center">Por devolver</th>
                                            <th class="text-center">En elaboración</th>
                                            <th class="text-center">Finalizado (firmado)</th>
                                            <th class="text-center">Cancelado</th>
                                            <th class="text-center">Productos devueltos</th>
                                            <th class="text-center">Días Acumulados</th>
                                            <th class="text-center">Promedio Días</th>
                                            <th class="text-center">Pases &gt; 30 Días</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: var(--font-body);">
                                        <!-- Cargado vía AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </details>

        </div>
    </div>

</section>

<!-- ======================================================== -->
<!-- MODAL 1: REGISTRAR ENTREGA Y FIRMA DIGITAL              -->
<!-- ======================================================== -->
<div class="modal fade pases-modal" id="modalRegistrarEntrega" tabindex="-1" aria-labelledby="modalEntregaTitle" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalEntregaTitle">
                    <i class="fa-solid fa-signature me-2 text-warning"></i> Registrar Entrega / Firma de Recibido
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="formRegistrarEntrega" onsubmit="return false;">
                    <input type="hidden" id="modal_entrega_pase_id" value="">
                    
                    <!-- Resumen del Pase -->
                    <div class="p-3 bg-white rounded border mb-3">
                        <div class="row g-2" style="font-size: var(--font-body);">
                            <div class="col-sm-3">
                                <span class="text-muted fw-semibold">Folio:</span>
                                <div id="modal_entrega_folio" class="fw-bold text-primary">-</div>
                            </div>
                            <div class="col-sm-5">
                                <span class="text-muted fw-semibold">Cliente:</span>
                                <div id="modal_entrega_cliente" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-muted fw-semibold">Proyecto:</span>
                                <div id="modal_entrega_proyecto" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted fw-semibold">Motivo de Salida:</span>
                                <div id="modal_entrega_motivo" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted fw-semibold">Fecha de Salida:</span>
                                <div id="modal_entrega_fecha" class="fw-bold text-dark">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Materiales / Partidas a Entregar -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark mb-1">
                            <i class="fa-solid fa-boxes-stacked text-secondary me-1"></i> Partidas / Materiales Incluidos en esta Entrega:
                        </label>
                        <div class="table-responsive bg-white rounded border" style="max-height: 160px; overflow-y: auto;">
                            <table class="table table-sm table-bordered mb-0" style="font-size: var(--font-body);">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th class="text-center" style="width: 40px;">#</th>
                                        <th>Material</th>
                                        <th class="text-center" style="width: 80px;">Cantidad</th>
                                        <th class="text-center" style="width: 70px;">Unidad</th>
                                    </tr>
                                </thead>
                                <tbody id="modal_entrega_tbody_partidas">
                                    <!-- Dinámico -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Captura de Usuario / Persona que Recibe -->
                    <div class="mb-3">
                        <label for="selectUsuarioRecibe" class="form-label fw-bold text-dark">
                            <i class="fa-solid fa-user-check text-success me-1"></i> Usuario / Persona que Recibe Física y Formalmente: <span class="text-danger">*</span>
                        </label>
                        <select id="selectUsuarioRecibe" class="form-select form-select-md shadow-sm" style="width: 100%; font-size: var(--font-body);" required>
                            <option value="">-- Seleccionar usuario del sistema que recibe --</option>
                            <option value="__OTRO__">✍️ [OTRO] Escribir nombre de receptor externo / cliente...</option>
                            <?php if (!empty($data['usuarios_sistema'])): ?>
                                <?php foreach ($data['usuarios_sistema'] as $usr): ?>
                                    <option value="<?= htmlspecialchars($usr['ccvemedico'] ?? $usr['ccveusuario']); ?>"
                                            data-clave="<?= htmlspecialchars($usr['ccvemedico'] ?? $usr['ccveusuario']); ?>"
                                            data-usuario="<?= htmlspecialchars($usr['usuario'] ?? ''); ?>"
                                            data-nombre="<?= htmlspecialchars($usr['nombre_completo'] ?? ''); ?>"
                                            data-email="<?= htmlspecialchars($usr['email'] ?? ''); ?>">
                                        <?= htmlspecialchars($usr['nombre_completo']); ?> (<?= htmlspecialchars($usr['usuario'] ?? $usr['ccvemedico']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>

                        <!-- Entrada para especificar receptor externo cuando se elija [OTRO] -->
                        <div id="containerNombreRecibeOtro" class="mt-2" style="display: none;">
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary border-end-0">
                                    <i class="fa-solid fa-user-pen"></i>
                                </span>
                                <input type="text" id="inputNombreRecibeOtro" class="form-control border-start-0" placeholder="Escriba el nombre completo y/o cargo del receptor externo...">
                            </div>
                            <small class="text-muted fst-italic">Ingrese el nombre completo del receptor que firmará de conformidad.</small>
                        </div>

                        <small class="text-muted d-block mt-1">
                            <i class="fa-solid fa-circle-info me-1"></i> Seleccione un usuario de la lista o elija "[OTRO]" para escribir un nombre externo.
                        </small>
                    </div>

                    <div id="avisoFirmaExistente" class="alert alert-info mb-2" style="display: none;">
                        La firma registrada se conservará. Puede actualizar la persona que recibe.
                    </div>
                    <!-- Cuadro de Firma Digital -->
                    <div id="capturaFirmaEntrega" class="mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold text-dark m-0">
                                <i class="fa-solid fa-pen-nib text-primary me-1"></i> Firma Digital de Recibido de Conformidad: <span class="text-danger">*</span>
                            </label>
                            <button type="button" id="btnLimpiarCanvasFirma" class="btn btn-sm btn-outline-danger py-1 px-3 d-inline-flex align-items-center gap-1 shadow-sm" onclick="limpiarCanvasFirma();" title="Limpiar trazo para volver a firmar">
                                <i class="fa-solid fa-eraser"></i> <span>Borrar Firma</span>
                            </button>
                        </div>
                        
                        <div class="signature-container p-1 shadow-sm">
                            <canvas id="canvasFirmaDigital" width="700" height="200" style="width: 100%; height: 200px; cursor: crosshair; display: block;"></canvas>
                        </div>
                        <small class="text-muted fst-italic">
                            <i class="fa-solid fa-hand-pointer me-1"></i> Dibuje su firma con el cursor del mouse, touchpad o directamente con el dedo en pantallas táctiles.
                        </small>
                    </div>


                </form>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between align-items-center py-2 px-4">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btnConfirmarGuardarEntrega" class="btn btn-success px-4 fw-bold">
                    <i class="fa-solid fa-check me-1"></i> Confirmar y Guardar Entrega
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL 2: VISOR DE EVIDENCIAS Y ADJUNTOS MULTIMEDIA       -->
<!-- ======================================================== -->
<div class="modal fade pases-modal" id="modalVisorEvidencias" tabindex="-1" aria-labelledby="modalVisorTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalVisorTitle">
                    <i class="fa-solid fa-photo-film me-2"></i> Visor de Evidencias de Entrega y Salida
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-0 position-relative visor-modal-body">
                <div class="row g-0 align-items-stretch">
                    <!-- Lista lateral de archivos -->
                    <div class="col-md-3 border-end p-3 visor-sidebar-col">
                        <h6 class="fw-bold mb-2 flex-shrink-0">
                            <i class="fa-solid fa-folder-open me-1"></i> Archivos del Pase
                        </h6>
                        <div class="list-group list-group-flush visor-sidebar-list" id="visorListaArchivos">
                            <!-- Dinámico -->
                        </div>
                    </div>

                    <!-- Área de visualización interactiva -->
                    <div class="col-md-9 p-3 visor-display-col">
                        <div id="visorDisplayContainer" class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center">
                            <span class="text-muted">Seleccione un archivo de la lista para previsualizarlo.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3 d-flex justify-content-between">
                <div id="visorFileInfo" class="small"></div>
                <button type="button" class="btn lfm-btn-action lfm-btn-action--quiet" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<!-- FIN CONTENIDO VISTA -->

<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<div id="loadModalPermisos"></div>

<!-- Scripts Reproductor Multimedia HTML5 (Video.js + Plyr Fallback) -->
<script src="<?= assets(); ?>/vendor/video-js/video.min.js"></script>
<script src="<?= assets(); ?>/vendor/video-js/es.js"></script>
<script src="<?= assets(); ?>/vendor/plyr/plyr.polyfilled.min.js"></script>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>
