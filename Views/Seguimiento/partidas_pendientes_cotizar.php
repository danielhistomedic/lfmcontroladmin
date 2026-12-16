<?php /* View: Seguimiento - Partidas Pendiente de Cotizar */ ?>
<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<link rel="stylesheet" href="<?= assets(); ?>/app/css/lfm-modulo.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/lfm-modulo.css'); ?>">
<!-- Estilos exclusivos del módulo, después del tema y de la escala tipográfica común. -->
<link rel="stylesheet" href="<?= assets() ?>/app/css/seguimiento_ordenes_cliente.css?v=<?= version(); ?>.<?= filemtime(__DIR__ . '/../../Assets/app/css/seguimiento_ordenes_cliente.css'); ?>">
<link rel="stylesheet" href="<?= assets() ?>/app/css/partidas_pendientes_cotizar.css?v=<?= version(); ?>.<?= filemtime(__DIR__ . '/../../Assets/app/css/partidas_pendientes_cotizar.css'); ?>">
<!-- Header Admin 02 -->
<?php require_once("Template/header_02.php"); ?>

<!-- CONTENIDO DE VISTA -->
<section role="main" class="content-body lfm-modulo seguimiento-ordenes-cliente ppc-page">

    <header class="page-header lfm-marca">
        <div class="lfm-marco lfm-marca-interior">
            <a class="lfm-marca-enlace" href="<?= htmlspecialchars(base_url(), ENT_QUOTES, 'UTF-8') ?>/inicio" aria-label="LFM Control, ir a Inicio">LFM Control</a>
            <span class="lfm-ruta"><?= htmlspecialchars($data['page_breadcrumb'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
        </div>
    </header>

    <div class="lfm-marco">
        <div class="lfm-contenido loading-panel-showing">
            <header class="lfm-introduccion">
                <h1><?= $data['page_form_title']; ?></h1>
            </header>
            <div class="loading-panel">
                <div class="bounce-loader">
                    <div class="bounce1"></div>
                    <div class="bounce2"></div>
                    <div class="bounce3"></div>
                </div>
            </div>

            <!-- ========== FILTROS ========== -->
            <section class="lfm-panel" id="panel_filtros" aria-labelledby="ppc_filtros">
                <h2 id="ppc_filtros">Filtros</h2>
                <div class="lfm-filtros">
                    <div class="form-group pt-0 mb-0">
                        <label class="form-label" for="filtro_proveedor">Proveedor:</label>
                        <select class="form-control select2 custom-select" id="filtro_proveedor" name="filtro_proveedor" style="width: 100%;">
                            <option value="">Todos los proveedores</option>
                        </select>
                    </div>

                    <div class="form-group pt-0 mb-0">
                        <label class="form-label" for="filtro_proyecto">Proyecto de Venta:</label>
                        <select class="form-control select2 custom-select" id="filtro_proyecto" name="filtro_proyecto" style="width: 100%;">
                            <option value="">Todos los proyectos</option>
                        </select>
                    </div>

                    <div class="form-group pt-0 mb-0">
                        <label class="form-label" for="filtro_solicitud">Folio Solicitud / Cotización:</label>
                        <input type="text" class="form-control" autocomplete="off" name="filtro_solicitud" id="filtro_solicitud" placeholder="Buscar por SC...">
                    </div>

                    <div class="form-group pt-0 mb-0">
                        <label class="form-label" for="filtro_antiguedad">Semáforo de Tiempo:</label>
                        <select class="form-control form-select selectpicker" name="filtro_antiguedad" id="filtro_antiguedad">
                            <option value="">Todos los Tiempos</option>
                            <option value="recientes">🟢 En tiempo (≤ 2 días)</option>
                            <option value="espera">🟡 En espera (3 a 5 días)</option>
                            <option value="demoradas">🔴 Demoradas (> 5 días)</option>
                            <option value="criticas">⚫ Críticas (> 10 días)</option>
                        </select>
                    </div>

                    <div class="form-group pt-0 mb-0">
                        <label class="form-label" for="filtro_fecha_ini">Fecha Inicio:</label>
                        <input type="text" class="form-control inputDateMask" autocomplete="off" data-toggle="datepicker"
                               name="filtro_fecha_ini" id="filtro_fecha_ini" placeholder="dd/mm/aaaa" required="" maxlength="10">
                    </div>

                    <div class="form-group pt-0 mb-0">
                        <label class="form-label" for="filtro_fecha_fin">Fecha Fin:</label>
                        <input type="text" class="form-control inputDateMask" autocomplete="off" data-toggle="datepicker"
                               name="filtro_fecha_fin" id="filtro_fecha_fin" placeholder="dd/mm/aaaa" required="" maxlength="10">
                    </div>

                    <div class="form-group pt-0 mb-0 ppc-search">
                        <label class="form-label" for="filtro_busqueda">Búsqueda Rápida:</label>
                        <input type="text" class="form-control" autocomplete="off" name="filtro_busqueda" id="filtro_busqueda" placeholder="Partida, descripción, material o cliente">
                    </div>

                    <div class="ppc-actions">
                        <button type="button" class="btn btn-primary lfm-btn-action lfm-btn-action--primary" id="btnFiltrar">
                            <i class="fa-regular fa-magnifying-glass me-1"></i> Buscar
                        </button>
                        <button type="button" class="btn btn-outline-secondary lfm-btn-action lfm-btn-action--quiet" id="btnLimpiar">
                            <i class="fa-regular fa-rotate-left me-1"></i> Limpiar
                        </button>
                    </div>

                </div>
            </section>

            <section class="row g-3" id="panel_kpis" aria-labelledby="ppc_resumen">
                <div class="col-12">
                    <p class="executive-eyebrow mb-1">Control de cotizaciones</p>
                    <h3 class="executive-heading mb-0" id="ppc_resumen">Resumen ejecutivo</h3>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="executive-kpi executive-kpi-open h-100">
                        <div class="executive-kpi-top"><h4>Partidas Pendientes</h4><i class="fa-solid fa-clipboard-question" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_total_partidas">0</div>
                        <div class="executive-kpi-caption">Sin precio de proveedor</div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="executive-kpi executive-kpi-soon h-100">
                        <div class="executive-kpi-top"><h4>Proveedores en Espera</h4><i class="fa-solid fa-truck-field" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_total_proveedores">0</div>
                        <div class="executive-kpi-caption">Con cotizaciones activas</div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="executive-kpi executive-kpi-supplier h-100">
                        <div class="executive-kpi-top"><h4>Proyectos Afectados</h4><i class="fa-solid fa-diagram-project" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_total_proyectos">0</div>
                        <div class="executive-kpi-caption" id="kpi_total_solicitudes_txt">0 Solicitudes SC</div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <article class="executive-kpi executive-kpi-late h-100">
                        <div class="executive-kpi-top"><h4>Demoradas (&gt; 5 días)</h4><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value" id="kpi_total_demoradas">0</div>
                        <div class="executive-kpi-caption" id="kpi_promedio_dias">Promedio: 0 días</div>
                    </article>
                </div>
            </section>

            <div class="lfm-panel" id="panel_lista_registros">
                <h2><i class="fa-regular fa-bars-staggered text-primary me-2" aria-hidden="true"></i>Lista de Partidas Pendientes de Cotizar</h2>
                <!-- Tabla de Partidas -->
                <div class="table-responsive export-table">
                    <table id="tablePartidasPendientes"
                           class="table table-bordered text-nowrap table-striped table-hover key-buttons border-bottom w-100">
                        <thead>
                            <tr>
                                <th class="border-bottom-0 fw-semibold text-center">Opciones</th>
                                <th class="border-bottom-0 fw-semibold text-center">Tiempo Sin Cotizar</th>
                                <th class="border-bottom-0 fw-semibold text-center">Solicitud Cotización</th>
                                <th class="border-bottom-0 fw-semibold text-center">Proyecto Venta</th>
                                <th class="border-bottom-0 fw-semibold text-center">Fecha Solicitud</th>
                                <th class="border-bottom-0 fw-semibold text-center">Proveedor</th>
                                <th class="border-bottom-0 fw-semibold text-center">Cliente</th>
                                <th class="border-bottom-0 fw-semibold text-center">Proyecto / Título</th>
                                <th class="border-bottom-0 fw-semibold text-center">Código Partida</th>
                                <th class="border-bottom-0 fw-semibold text-center" style="max-width: 450px;">Descripción de Partida</th>
                                <th class="border-bottom-0 fw-semibold text-center">Cantidad</th>
                                <th class="border-bottom-0 fw-semibold text-center">Estatus Cotización</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <!-- Fin Tabla de Partidas -->

            </div>
            <!-- ========== FIN LISTA ========== -->

        </div>

    </div>
    <!-- end: page -->

</section>

<!-- =========================================================
     MODAL: DETALLE DE SOLICITUD DE COTIZACIÓN Y PARTIDAS
========================================================= -->
<div class="modal fade seguimiento-ordenes-cliente" id="modalDetalleSolicitud" tabindex="-1" aria-labelledby="modalDetalleSolicitudLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-regular fa-file-invoice-dollar fs-18"></i>
                    <h5 class="modal-title fw-bold mb-0 text-white" id="modalDetalleSolicitudLabel">
                        Detalle de Solicitud de Cotización
                    </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-light">

                <!-- Bloque Cabecera -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body p-3">
                        <div class="row g-3">
                            <div class="col-12 col-md-3">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Folio Solicitud</span>
                                <span class="fw-bold fs-14 text-primary" id="mdl_folio_solicitud">—</span>
                            </div>
                            <div class="col-12 col-md-3">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Fecha Envío</span>
                                <span class="fw-semibold fs-13 text-dark" id="mdl_fecha_solicitud">—</span>
                            </div>
                            <div class="col-12 col-md-3">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Tiempo Transcurrido</span>
                                <div id="mdl_tiempo_transcurrido">—</div>
                            </div>
                            <div class="col-12 col-md-3">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Proyecto de Venta</span>
                                <span class="fw-bold fs-13 text-dark" id="mdl_proyecto_id">—</span>
                            </div>

                            <div class="col-12 col-md-4 border-top pt-2">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Proveedor</span>
                                <span class="fw-bold fs-13 text-dark" id="mdl_proveedor_nombre">—</span>
                            </div>
                            <div class="col-12 col-md-4 border-top pt-2">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Contacto / Correo</span>
                                <span class="fs-12 text-dark" id="mdl_proveedor_contacto">—</span>
                            </div>
                            <div class="col-12 col-md-4 border-top pt-2">
                                <span class="text-muted fs-11 text-uppercase fw-semibold d-block">Cliente del Proyecto</span>
                                <span class="fw-semibold fs-12 text-dark" id="mdl_cliente_nombre">—</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bloque Resumen de Partidas -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="fw-bold text-primary fs-13">
                            <i class="fa-regular fa-list-check me-1"></i> Desglose de Partidas de la Solicitud
                        </span>
                        <div class="d-flex gap-2" id="mdl_partidas_resumen_badge">
                            <!-- Badges generados por JS -->
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0 align-middle fs-12" id="tableMdlPartidas">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">#</th>
                                        <th style="width: 120px;">Código Partida</th>
                                        <th>Descripción</th>
                                        <th class="text-center" style="width: 90px;">Cantidad</th>
                                        <th class="text-end" style="width: 120px;">Precio Cotizado</th>
                                        <th class="text-end" style="width: 120px;">Importe</th>
                                        <th class="text-center" style="width: 120px;">Estatus</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyMdlPartidas">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bloque Adjuntos de Cotización si existen -->
                <div class="card border-0 shadow-sm d-none" id="cardMdlAdjuntos">
                    <div class="card-header bg-white py-2 border-bottom">
                        <span class="fw-bold text-primary fs-13">
                            <i class="fa-regular fa-paperclip me-1"></i> Archivos Adjuntos
                        </span>
                    </div>
                    <div class="card-body p-3" id="containerMdlAdjuntos">
                    </div>
                </div>

            </div>

            <div class="modal-footer bg-white py-2">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
                    <i class="fa-regular fa-xmark me-1"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>
