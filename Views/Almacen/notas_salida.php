<?php /* View: Almacén - Reporte de Notas de Salida */ ?>
<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->
<link rel="stylesheet" href="<?= assets(); ?>/app/css/lfm-modulo.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/lfm-modulo.css'); ?>">
<link rel="stylesheet" href="<?= assets(); ?>/app/css/almacen_notas_salida.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/almacen_notas_salida.css'); ?>">




<!-- Header Admin 02 -->
<?php require_once("Template/header_02.php"); ?>

<!-- CONTENIDO DE VISTA -->
<section role="main" class="content-body lfm-modulo notas-page">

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
                <p class="lfm-secundario mb-2">Busca por folio, documento, cliente, almacén, persona, estatus, firma, proyecto, orden de compra del cliente, factura, vendedor o producto (clave, CCN o descripción).</p>
                <form id="formFiltrosNotas">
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

                        <!-- Búsqueda General -->
                        <div class="col-md-4 col-sm-8">
                            <label for="txtFiltroBusqueda" class="form-label">
                                <i class="fa-solid fa-magnifying-glass me-1 text-info"></i> Buscar notas de salida
                            </label>
                            <input type="text" id="txtFiltroBusqueda" class="form-control filter-control" maxlength="200" placeholder="Nota, cliente, proyecto, orden, factura, vendedor o producto…">
                        </div>

                        <!-- Botones de Acción -->
                        <div class="col-md-2 col-sm-4 d-flex gap-2">
                            <button type="submit" id="btnAplicarFiltros" class="btn btn-primary lfm-btn-action lfm-btn-action--primary flex-grow-1" title="Aplicar filtros">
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
            <!-- 2. DASHBOARD KPI: INDICADORES CLAVE DE DESEMPEÑO         -->
            <!-- ======================================================== -->
            <section id="panel_kpis">
                <p class="notas-eyebrow mb-1">Control de salidas de almac&eacute;n</p>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <h2 class="m-0 fw-bold">Resumen ejecutivo</h2>
                </div>
                <div id="container_kpi_cards">
                    <article class="executive-kpi executive-kpi-open">
                        <div class="executive-kpi-top"><h4><button type="button" data-kpi-nota="total_notas" aria-controls="tableNotasSalida" aria-pressed="false" aria-describedby="kpi_total_notas">Total Salidas</button></h4><i class="fa-solid fa-list" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_total_notas">0</div>
                        <span class="executive-kpi-caption">Todos los almacenes</span>
                    </article>
                    <article class="executive-kpi executive-kpi-soon">
                        <div class="executive-kpi-top"><h4><button type="button" data-kpi-nota="en_proceso" aria-controls="tableNotasSalida" aria-pressed="false" aria-describedby="kpi_en_proceso">En proceso</button></h4><i class="fa-solid fa-clock" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_en_proceso">0</div>
                        <span class="executive-kpi-caption">Pendientes de contabilizar</span>
                    </article>
                    <article class="executive-kpi executive-kpi-complete">
                        <div class="executive-kpi-top"><h4><button type="button" data-kpi-nota="contabilizadas" aria-controls="tableNotasSalida" aria-pressed="false" aria-describedby="kpi_contabilizadas">Contabilizadas</button></h4><i class="fa-solid fa-check-double" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_contabilizadas">0</div>
                        <span class="executive-kpi-caption">Afectaron inventario</span>
                    </article>
                    <article class="executive-kpi executive-kpi-late">
                        <div class="executive-kpi-top"><h4><button type="button" data-kpi-nota="canceladas" aria-controls="tableNotasSalida" aria-pressed="false" aria-describedby="kpi_canceladas">Canceladas</button></h4><i class="fa-solid fa-ban" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_canceladas">0</div>
                        <span class="executive-kpi-caption">Notas canceladas</span>
                    </article>
                    <article class="executive-kpi executive-kpi-open">
                        <div class="executive-kpi-top"><h4><button type="button" data-kpi-nota="con_firma" aria-controls="tableNotasSalida" aria-pressed="false" aria-describedby="kpi_con_firma">Con firma</button></h4><i class="fa-solid fa-signature" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_con_firma">0</div>
                        <span class="executive-kpi-caption">Recepción firmada</span>
                    </article>
                    <article class="executive-kpi executive-kpi-soon">
                        <div class="executive-kpi-top"><h4><button type="button" data-kpi-nota="pendientes_firma" aria-controls="tableNotasSalida" aria-pressed="false" aria-describedby="kpi_pendientes_firma">Sin firma</button></h4><i class="fa-solid fa-pen" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_pendientes_firma">0</div>
                        <span class="executive-kpi-caption">Pendientes de firma</span>
                    </article>
                </div>
            </section>

            <details class="lfm-panel" id="analisisNotas">
                <summary class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="fw-bold me-auto"><i class="fa-solid fa-chart-line me-2 text-primary" aria-hidden="true"></i>Notas de salida contabilizadas y pendientes</span>
                    <span class="badge bg-warning-lighten text-dark border border-warning px-3 py-1 fw-bold" id="badge_alertas_almacen">
                            <i class="fa-solid fa-bell me-1 text-warning"></i> 0 Salidas Requieren Atención
                        </span>
                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <div class="pt-3">
                    <div class="row g-3">
                        <!-- Clientes / Destinos con Más Salidas -->
                        <div class="col-md-4 col-sm-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-primary mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-building me-1 text-secondary"></i> Clientes y destinos con más movimientos
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_top_clientes_notas">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Almacenes Emisores -->
                        <div class="col-md-4 col-sm-6">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-primary mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-warehouse me-1 text-secondary"></i> Almacenes con mayor emisión
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_top_almacenes_notas">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Salidas Pendientes de Atención (Sin firma o en proceso) -->
                        <div class="col-md-4 col-sm-12">
                            <div class="p-3 bg-light rounded border h-100">
                                <h6 class="fw-bold text-danger mb-2 border-bottom pb-1">
                                    <i class="fa-solid fa-triangle-exclamation me-1 text-danger"></i> Pendientes de firma o en proceso · 4 más recientes
                                </h6>
                                <ul class="list-unstyled mb-0" id="list_alertas_notas">
                                    <li class="text-muted fst-italic">Cargando datos...</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </details>

            <!-- ======================================================== -->
            <!-- 4. LISTADO PRINCIPAL DE NOTAS DE SALIDA (DATATABLES)    -->
            <!-- ======================================================== -->
            <section class="lfm-panel">
                <header class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h2 class="card-title m-0">
                        <i class="fa-solid fa-boxes-stacked me-2 text-primary"></i> <?= $data['page_card_title']; ?>
                    </h2>
                    <div class="d-flex align-items-center gap-2">
                        <span id="estadoKpiNotas" role="status"></span>
                        <button type="button" id="quitarKpiNotas" class="btn lfm-btn-action lfm-btn-action--quiet" hidden>Quitar filtro</button>
                    </div>
                    <span class="lfm-secundario">
                        <i class="fa-solid fa-hand-pointer me-1"></i> Haga clic en cualquier fila para ver el desglose inferior
                    </span>
                </header>

                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover width-full" id="tableNotasSalida">
                            <thead>
                                <tr>
                                    <!-- Requerimiento 2: Dos columnas al inicio -->
                                    <th class="text-center" style="width: 135px;">Estatus</th>
                                    <th class="text-center" style="width: 180px;">Opciones</th>

                                    <!-- Datos de la Salida -->
                                    <th class="text-center" style="width: 110px;">Folio</th>
                                    <th class="text-center" style="width: 95px;">Fecha Salida</th>
                                    <th>Tipo Salida</th>
                                    <th>Almacén Origen</th>
                                    <th>Cliente / Destino</th>
                                    <th>Documento Salida</th>
                                    <th>Solicitó / Entregó</th>
                                    <th>Receptor / Firma</th>
                                    <th class="text-center" style="width: 90px;">Partidas / Piezas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Cargado vía AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ======================================================== -->
            <!-- 5. PANEL DE DETALLE INFERIOR DE LA NOTA SELECCIONADA    -->
            <!-- ======================================================== -->
            <div id="panelDetalleNota" class="lfm-panel" style="display: none;">
                <div class="detail-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-file-invoice text-warning fs-5 me-2"></i>
                        <h5 class="m-0 text-white fw-bold">
                            Detalle de la Nota de Salida: <span id="det_folio_title" class="badge bg-primary ms-1">-</span>
                        </h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span id="det_estatus_badge"></span>
                        <span id="det_firma_badge"></span>
                        <button type="button" class="btn btn-sm btn-outline-light" onclick="cerrarPanelDetalleNota()" title="Cerrar panel de detalle">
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
                                    <i class="fa-solid fa-circle-info me-1"></i> Información General de la Salida de Almacén
                                </h6>
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Folio Nota:</span>
                                        <div id="det_folio" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Fecha de Salida:</span>
                                        <div id="det_fecha" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Almacén Origen:</span>
                                        <div id="det_almacen_origen" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Almacén Destino:</span>
                                        <div id="det_almacen_destino" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Cliente:</span>
                                        <div id="det_cliente" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Proyecto / Venta:</span>
                                        <div id="det_proyecto" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Tipo Documento:</span>
                                        <div id="det_tipo_docto" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Documento de Salida (PO/Ref):</span>
                                        <div id="det_num_docto" class="fw-bold text-primary">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Solicitado por:</span>
                                        <div id="det_solicita" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <span class="text-muted fw-semibold">Entregado por:</span>
                                        <div id="det_entrega" class="fw-bold text-dark">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Control de Recepción y Firma -->
                        <div class="col-lg-5">
                            <div class="p-3 bg-light rounded border h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">
                                        <i class="fa-solid fa-signature me-1"></i> Estado de la Firma Digital de Recibido
                                    </h6>
                                    <div class="mb-2">
                                        <span class="text-muted fw-semibold">Persona / Receptor:</span>
                                        <div id="det_persona_recibe" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="text-muted fw-semibold">Fecha y Hora de Firma:</span>
                                        <div id="det_fecha_firma" class="fw-bold text-dark">-</div>
                                    </div>
                                    <div class="text-center p-2 bg-white rounded border" id="container_firma_preview">
                                        <span class="text-muted fst-italic">Sin firma registrada</span>
                                    </div>
                                </div>
                                <div class="mt-3 text-end" id="container_btn_firmar_detalle">
                                    <!-- Botón dinámico para firmar si aún no está firmada -->
                                </div>
                            </div>
                        </div>

                        <!-- Partidas y Materiales Afectados en Inventario -->
                        <div class="col-12">
                            <div class="card shadow-none border">
                                <div class="card-header bg-light py-2">
                                    <h6 class="m-0 fw-bold text-dark">
                                        <i class="fa-solid fa-boxes-stacked me-1 text-primary"></i> Partidas y Materiales Afectados en Inventario
                                    </h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped table-bordered mb-0" id="tableDetallePartidasNota">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width: 40px;">#</th>
                                                    <th class="text-center" style="width: 100px;">Clave</th>
                                                    <th class="text-center" style="width: 110px;">CCN</th>
                                                    <th>Descripción del Material</th>
                                                    <th class="text-center" style="width: 80px;">Cantidad</th>
                                                    <th class="text-center" style="width: 70px;">Unidad</th>
                                                    <th class="text-center" style="width: 100px;">Lote</th>
                                                    <th class="text-center" style="width: 100px;">Serie</th>
                                                    <th class="text-end" style="width: 110px;">Costo Unit.</th>
                                                    <th class="text-end" style="width: 110px;">Importe</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbodyPartidasNota">
                                                <!-- Cargado dinámicamente -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ======================================================== -->
<!-- MODAL: REGISTRAR FIRMA DIGITAL DE SALIDA DE ALMACÉN      -->
<!-- ======================================================== -->
<div class="modal fade notas-modal" id="modalRegistrarFirmaNota" tabindex="-1" aria-labelledby="modalFirmaNotaTitle" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalFirmaNotaTitle">
                    <i class="fa-solid fa-signature me-2 text-warning"></i> Registrar Firma de Recibido / Entrega de Salida
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="formRegistrarFirmaNota" onsubmit="return false;">
                    <input type="hidden" id="modal_nota_id" value="">

                    <!-- Resumen de la Nota -->
                    <div class="p-3 bg-white rounded border mb-3">
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <span class="text-muted fw-semibold">Folio:</span>
                                <div id="modal_folio_nota" class="fw-bold text-primary">-</div>
                            </div>
                            <div class="col-sm-8">
                                <span class="text-muted fw-semibold">Cliente / Destino:</span>
                                <div id="modal_cliente_nota" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-muted fw-semibold">Fecha Salida:</span>
                                <div id="modal_fecha_nota" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-muted fw-semibold">Almacén Origen:</span>
                                <div id="modal_almacen_nota" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-sm-4">
                                <span class="text-muted fw-semibold">Documento Salida:</span>
                                <div id="modal_num_docto_nota" class="fw-bold text-primary">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Materiales / Partidas a Entregar -->
                    <div class="mb-3">
                        <label class="form-label mb-1">
                            <i class="fa-solid fa-boxes-stacked text-secondary me-1"></i> Partidas Incluidas en esta Salida:
                        </label>
                        <div class="table-responsive bg-white rounded border" style="max-height: 150px; overflow-y: auto;">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th class="text-center" style="width: 40px;">#</th>
                                        <th>Material</th>
                                        <th class="text-center" style="width: 80px;">Cantidad</th>
                                        <th class="text-center" style="width: 70px;">Unidad</th>
                                    </tr>
                                </thead>
                                <tbody id="modal_tbody_partidas_nota">
                                    <!-- Dinámico -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Captura de Usuario / Persona que Recibe -->
                    <div class="mb-3">
                        <label for="selectUsuarioRecibeNota" class="form-label fw-bold text-dark">
                            <i class="fa-solid fa-user-check text-success me-1"></i> Usuario / Persona que Recibe la Mercancía: <span class="text-danger">*</span>
                        </label>
                        <select id="selectUsuarioRecibeNota" class="form-select form-select-md shadow-sm" style="width: 100%;" required>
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
                        <div id="containerNombreRecibeOtroNota" class="mt-2" style="display: none;">
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary border-end-0">
                                    <i class="fa-solid fa-user-pen"></i>
                                </span>
                                <input type="text" id="inputNombreRecibeOtroNota" class="form-control border-start-0" placeholder="Escriba el nombre completo y/o cargo del receptor externo...">
                            </div>
                            <small class="text-muted fst-italic">Ingrese el nombre completo del receptor que firmará de conformidad.</small>
                        </div>
                    </div>

                    <!-- Cuadro de Firma Digital -->
                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold text-dark m-0">
                                <i class="fa-solid fa-pen-nib text-primary me-1"></i> Firma Digital de Conformidad: <span class="text-danger">*</span>
                            </label>
                            <button type="button" id="btnLimpiarCanvasFirmaNota" class="btn btn-sm btn-outline-danger py-1 px-3 d-inline-flex align-items-center gap-1 shadow-sm" onclick="limpiarCanvasFirmaNota();" title="Limpiar trazo para volver a firmar">
                                <i class="fa-solid fa-eraser"></i> <span>Borrar Firma</span>
                            </button>
                        </div>

                        <div class="signature-container p-1 shadow-sm">
                            <canvas id="canvasFirmaDigitalNota" width="700" height="200" style="width: 100%; height: 200px; cursor: crosshair; display: block;"></canvas>
                        </div>
                        <small class="text-muted fst-italic">
                            <i class="fa-solid fa-hand-pointer me-1"></i> Dibuje su firma con el cursor del mouse, touchpad o directamente con el dedo en pantallas táctiles.
                        </small>
                    </div>

                </form>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between align-items-center py-2 px-4">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="btnConfirmarGuardarFirmaNota" class="btn btn-success px-4 fw-bold">
                    <i class="fa-solid fa-check me-1"></i> Confirmar y Guardar Firma
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<div id="loadModalPermisos"></div>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>
