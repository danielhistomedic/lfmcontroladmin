<?php /* View: Almacén - Control de Productos Reservados */ ?>
<!-- Header Admin 01 -->
<?php require_once("Template/header_01.php"); ?>

<!-- Theme Custom CSS -->
<link rel="stylesheet" href="<?= assets(); ?>/app/css/lfm-modulo.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/lfm-modulo.css'); ?>">
<link rel="stylesheet" href="<?= assets(); ?>/app/css/almacen_reservados.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/almacen_reservados.css'); ?>">




<!-- Header Admin 02 -->
<?php require_once("Template/header_02.php"); ?>

<!-- CONTENIDO DE VISTA -->
<section role="main" class="content-body lfm-modulo reservados-page">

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
                <form id="formFiltrosReservados">
                    <div class="lfm-filtros">
                        <!-- Filtro a) Por Cliente -->
                        <div class="reservas-cliente">
                            <label for="selectFiltroCliente" class="form-label">
                                <i class="fa-solid fa-user-tag me-1 text-info"></i> Cliente:
                            </label>
                            <select id="selectFiltroCliente" class="form-select filter-control">
                                <option value="">-- Todos los clientes con reservas --</option>
                                <?php if (!empty($data['clientes'])): ?>
                                    <?php foreach ($data['clientes'] as $cli): ?>
                                        <option value="<?= htmlspecialchars($cli['id']); ?>">
                                            <?= htmlspecialchars($cli['nombre_cliente']); ?> (<?= $cli['total_reservas']; ?> reservas)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="reservas-campo">
                            <label for="txtBusquedaReservas" class="form-label">
                                <i class="fa-solid fa-magnifying-glass me-1 text-info" aria-hidden="true"></i> Buscar reservas
                            </label>
                            <input type="text" id="txtBusquedaReservas" class="form-control filter-control" maxlength="200"
                                placeholder="Cliente, vendedor, proyecto u OC" aria-describedby="ayudaBusquedaReservas">
                            <small id="ayudaBusquedaReservas" class="visually-hidden">Cliente, vendedor, proyecto o número de orden de compra del cliente</small>
                        </div>

                        <!-- Filtro c) Por Tiempo / Antigüedad -->
                        <div class="reservas-campo">
                            <label for="selectFiltroAntiguedad" class="form-label">
                                <i class="fa-solid fa-clock-rotate-left me-1 text-warning"></i> Antigüedad de Reserva:
                            </label>
                            <select id="selectFiltroAntiguedad" class="form-select filter-control">
                                <option value="">-- Cualquier tiempo --</option>
                                <option value="menos7">Recientes (&lt; 7 días)</option>
                                <option value="7a15">Atención (7 a 15 días)</option>
                                <option value="15a30">Urgentes (15 a 30 días)</option>
                                <option value="mas30">Críticas (&gt; 30 días)</option>
                            </select>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="reservas-acciones d-flex gap-2">
                            <button type="submit" id="btnAplicarFiltros" class="btn btn-primary lfm-btn-action lfm-btn-action--primary flex-grow-1">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Filtrar
                            </button>
                            <button type="button" id="btnLimpiarFiltros" class="btn btn-outline-secondary lfm-btn-action lfm-btn-action--quiet" title="Limpiar filtros">
                                <i class="fa-solid fa-rotate-left"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ========== TARJETAS KPI ========== -->
            <section id="panel_kpis" aria-labelledby="reservas-resumen">
                <p class="reservas-eyebrow mb-1">Control de reservas</p>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <h2 id="reservas-resumen" class="m-0 fw-bold">Resumen ejecutivo</h2>
                    <span class="reservas-scope">Retenci&oacute;n y disponibilidad</span>
                </div>
                <div id="container_kpi_cards">
                    <article class="executive-kpi executive-kpi-open">
                        <div class="executive-kpi-top"><h4>Partidas Reservadas</h4><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_total_partidas">0</div>
                        <span class="executive-kpi-caption" id="kpi_sub_partidas">Líneas de productos</span>
                    </article>
                    <article class="executive-kpi executive-kpi-soon">
                        <div class="executive-kpi-top"><h4>Piezas Retenidas</h4><i class="fa-solid fa-layer-group" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_total_unidades">0</div>
                        <span class="executive-kpi-caption">Unidades apartadas</span>
                    </article>
                    <article class="executive-kpi executive-kpi-supplier">
                        <div class="executive-kpi-top"><h4>Clientes con Reserva</h4><i class="fa-solid fa-users" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_total_clientes">0</div>
                        <span class="executive-kpi-caption">Clientes únicos</span>
                    </article>
                    <article class="executive-kpi executive-kpi-late">
                        <div class="executive-kpi-top"><h4>Antigüedad &gt; 15 Días</h4><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></div>
                        <div class="executive-kpi-value lfm-kpi-valor" id="kpi_criticas">0</div>
                        <span class="executive-kpi-caption">Requieren seguimiento</span>
                    </article>
                </div>
            </section>

            <section class="lfm-panel">
                <header class="mb-3">
                    <h2 class="card-title m-0"><?= $data['page_card_title']; ?></h2>
                </header>

                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover width-full" id="tableProductosReservados">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 75px;">Foto(s)</th>
                                    <th class="col-cliente" style="min-width: 220px;">Cliente</th>
                                    <th class="text-center" style="width: 150px;">Tiempo Reservado</th>
                                    <th class="text-center">Fecha Reserva</th>
                                    <th class="text-center">Cant. Reservada</th>
                                    <th>Clave</th>
                                    <th>CCN</th>
                                    <th class="col-descripcion" style="min-width: 320px;">Descripción</th>
                                    <th>Almacén</th>
                                    <th>Orden Compra / Pedido</th>
                                    <th>Marca</th>
                                    <th>Submarca</th>
                                    <th>Línea Producto</th>
                                    <th>Categoría</th>
                                    <th>Usuario que Reservó</th>
                                </tr>
                                <tr class="filters-row">
                                    <th class="p-1 text-center"><button type="button" id="btnResetColFiltersReservados" class="btn btn-sm btn-outline-secondary py-0 px-1" title="Limpiar filtros de columna"><i class="fa-solid fa-filter-circle-xmark"></i></button></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Cliente..." style="min-width: 120px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Tiempo..." style="min-width: 90px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Fecha..." style="min-width: 80px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Cant..." style="min-width: 60px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Clave..." style="min-width: 70px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="CCN..." style="min-width: 70px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Descripción..." style="min-width: 140px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Almacén..." style="min-width: 80px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="OC / Pedido..." style="min-width: 90px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Marca..." style="min-width: 70px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Submarca..." style="min-width: 70px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Línea..." style="min-width: 70px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Categoría..." style="min-width: 70px;"></th>
                                    <th class="p-1"><input type="text" class="form-control form-control-sm col-filter-input" placeholder="Usuario..." style="min-width: 70px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Cargado vía AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </div>
    </div>

</section>

<!-- Modal de Visualización de Fotografías en Carrusel / Slide -->
<div class="modal fade reservados-modal" id="modalFotoProducto" tabindex="-1" aria-labelledby="modalFotoProductoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="modalFotoProductoTitle"><i class="fa-solid fa-images me-2 text-warning"></i>Fotografías del Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-dark position-relative overflow-hidden">
                <div id="carouselFotosProducto" class="carousel slide carousel-fade" data-bs-ride="false" data-bs-interval="false">
                    <!-- Indicadores -->
                    <div class="carousel-indicators" id="carouselIndicatorsFotos"></div>
                    
                    <!-- Diapositivas -->
                    <div class="carousel-inner" id="carouselInnerFotos" style="height: 460px;">
                        <!-- Insertadas dinámicamente -->
                    </div>
                    
                    <!-- Control Anterior -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselFotosProducto" data-bs-slide="prev" style="width: 12%;">
                        <span class="carousel-control-prev-icon p-3 bg-dark rounded-circle bg-opacity-75" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>

                    <!-- Control Siguiente -->
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselFotosProducto" data-bs-slide="next" style="width: 12%;">
                        <span class="carousel-control-next-icon p-3 bg-dark rounded-circle bg-opacity-75" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between align-items-center py-2 px-3">
                <div id="carouselFotoCaption" class="fw-semibold text-secondary">
                    <!-- Contador de foto -->
                </div>
                <div class="d-flex align-items-center gap-2" id="boxRotarFotos">
                    <button type="button" class="btn btn-outline-dark btn-sm px-3 shadow-sm" id="btnGirarFotoIzq" onclick="rotarFotoModal('izq')" title="Girar 90° a la izquierda">
                        <i class="fa-solid fa-rotate-left me-1 text-primary"></i> Girar Izquierda
                    </button>
                    <button type="button" class="btn btn-outline-dark btn-sm px-3 shadow-sm" id="btnGirarFotoDer" onclick="rotarFotoModal('der')" title="Girar 90° a la derecha">
                        <i class="fa-solid fa-rotate-right me-1 text-primary"></i> Girar Derecha
                    </button>
                    <span id="msgRotacionEstado" class="text-success fw-bold small ms-1" style="display: none;">
                        <i class="fa-solid fa-circle-check me-1"></i>Guardado
                    </span>
                </div>
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<!-- FIN CONTENIDO VISTA -->

<!-- Footer Admin 01 -->
<?php require_once("Template/footer_01.php"); ?>

<div id="loadModalPermisos"></div>

<!-- Footer Admin 02 -->
<?php require_once("Template/footer_02.php"); ?>
