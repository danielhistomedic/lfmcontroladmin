/** DataTables: diseño aprobado compartido en datatable-layout.js; contrato propio conservado. */
/*==================================================================
[ JS: Almacén - Reporte de Notas de Salida ]
==================================================================*/

var tableNotas = null;
var selectedNotaId = null;

// Signature Pad state
var canvasNota = null;
var ctxNota = null;
var isDrawingNota = false;
var hasSignatureNota = false;
var lastXNota = 0;
var lastYNota = 0;

document.addEventListener("DOMContentLoaded", function () {
    // 1. Inicializar DataTables Principal
    iniciarFiltrosKpiNotas();
    initDataTableNotas();
    if (typeof menu !== 'undefined') validaPermisoExportar(menu);

    // 2. Inicializar Signature Pad para Notas
    initSignaturePadNota();

    // 3. Inicializar selector de Usuario Recibe
    initSelectUsuarioRecibeNota();

    document.getElementById('formFiltrosNotas').addEventListener('submit', event => {
        event.preventDefault();
        ejecutarBusquedaNotas();
    });
    document.getElementById('btnLimpiarFiltros').addEventListener('click', limpiarFiltrosNotas);

    // Botón borrar firma en modal
    const btnBorrarFirma = document.getElementById('btnLimpiarCanvasFirmaNota');
    if (btnBorrarFirma) {
        btnBorrarFirma.addEventListener('click', function (e) {
            e.preventDefault();
            limpiarCanvasFirmaNota();
        });
        btnBorrarFirma.addEventListener('touchend', function (e) {
            e.preventDefault();
            limpiarCanvasFirmaNota();
        }, { passive: false });
    }

    // Botón confirmar firma en modal
    const btnConfirmarFirma = document.getElementById('btnConfirmarGuardarFirmaNota');
    if (btnConfirmarFirma) {
        btnConfirmarFirma.addEventListener('click', function () {
            guardarFirmaNota();
        });
    }
});

/*==================================================================
[ 1. DataTables Principal de Notas de Salida ]
==================================================================*/

function initDataTableNotas() {
    const tableEl = '#tableNotasSalida';

    if ($.fn.DataTable.isDataTable(tableEl)) {
        $(tableEl).DataTable().destroy();
        $(tableEl).find('tbody').empty();
    }

    tableNotas = LfmTables.create($(tableEl), {
        destroy: true,
        processing: true,
        serverSide: false,
        buttons: [
            { extend: 'excelHtml5', title: 'Notas de salida', exportOptions: { modifier: { selected: null } } },
            { extend: 'colvis', postfixButtons: ['colvisRestore'] }
        ],
        responsive: true,
        order: [[3, "desc"], [2, "desc"]], // Ordenar por fecha desc, luego folio desc
        iDisplayLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Todos"]
        ],
        language: idioma_espanol,
        ajax: {
            url: base_url + '/almacen/getNotasSalida',
            type: 'POST',
            data: function (d) {
                return $.extend({}, d, obtenerValoresFiltrosNotas());
            },
            dataSrc: function (json) {
                if (json && json.status) {
                    actualizarKpisNotas(json.kpis);
                    actualizarAnalisisNotas(json.analisis);
                    return json.data || [];
                }
                return [];
            }
        },
        columns: [
            // ========================================================
            // COLUMNA 1: ESTATUS (Requerimiento del usuario)
            // ========================================================
            {
                data: 'estatus',
                className: 'text-center',
                orderable: true,
                render: function (data, type, row) {
                    const est = (data || '').toUpperCase();
                    if (est === 'CONTABILIZADA') {
                        return `<span class="badge-status-contabilizada"><i class="fa-solid fa-check-double"></i> Contabilizada</span>`;
                    } else if (est === 'EN PROCESO') {
                        return `<span class="badge-status-en-proceso"><i class="fa-solid fa-hourglass-half"></i> En Proceso</span>`;
                    } else if (est === 'CANCELADA') {
                        return `<span class="badge-status-cancelada"><i class="fa-solid fa-ban"></i> Cancelada</span>`;
                    }
                    return `<span class="badge bg-secondary">${htmlEncode(data)}</span>`;
                }
            },
            // ========================================================
            // COLUMNA 2: OPCIONES (Requerimiento del usuario)
            // ========================================================
            {
                data: null,
                className: 'text-center',
                orderable: false,
                render: function (data, type, row) {
                    const esCancelada = (row.estatus === 'CANCELADA');
                    const tieneFirma = (parseInt(row.tiene_firma) === 1);

                    let btnFirmar = '';
                    if (!tieneFirma && !esCancelada) {
                        btnFirmar = `
                            <button type="button" class="btn btn-sm btn-success py-1 px-2" 
                                    onclick="abrirModalFirmaNota(${row.id}); event.stopPropagation();" 
                                    title="Firmar Salida (Acuse Digital)">
                                <i class="fa-solid fa-signature"></i>
                            </button>
                        `;
                    } else if (tieneFirma) {
                        btnFirmar = `
                            <span class="badge bg-success bg-opacity-25 text-success border border-success py-1 px-2" title="Firma Registrada">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        `;
                    }

                    return `
                        <div class="btn-group align-items-center" role="group">
                            <button type="button" class="btn btn-sm nota-ver-detalle me-1" 
                                    onclick="cargarDetalleNota(${row.id}); event.stopPropagation();" 
                                    title="Ver Detalle de Partidas y Salida">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i> Ver Detalle
                            </button>
                            ${btnFirmar}
                        </div>
                    `;
                }
            },
            // ========================================================
            // RESTO DE COLUMNAS DE LA SALIDA
            // ========================================================
            {
                data: 'folio',
                className: 'text-center fw-bold text-primary',
                render: function (data, type, row) {
                    return `<span class="badge bg-light text-primary border border-primary px-2 py-1">${data}</span>`;
                }
            },
            {
                data: 'fecha',
                className: 'text-center',
                render: function (data) {
                    if (!data) return '-';
                    return `<span class="fw-semibold">${data}</span>`;
                }
            },
            {
                data: 'tipo_docto_almacen',
                render: function (data) {
                    return `<small class="fw-semibold text-body"><i class="fa-solid fa-file-lines me-1"></i>${htmlEncode(data || 'Salida')}</small>`;
                }
            },
            {
                data: 'almacen_origen',
                render: function (data, type, row) {
                    const dest = row.almacen_destino ? `<br><small class="text-muted"><i class="fa-solid fa-arrow-right me-1"></i>Dest: ${htmlEncode(row.almacen_destino)}</small>` : '';
                    return `<div><strong>${htmlEncode(data || row.ccvealmacen)}</strong>${dest}</div>`;
                }
            },
            {
                data: 'nombre_cliente',
                render: function (data, type, row) {
                    const area = row.area_afectada ? `<br><small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i>${htmlEncode(row.area_afectada)}</small>` : '';
                    return `<div><strong>${htmlEncode(data || 'Público General')}</strong>${area}</div>`;
                }
            },
            {
                data: 'num_documento_salida',
                render: function (data, type, row) {
                    if (!data || data === '') return '<span class="text-muted">-</span>';
                    const py = row.proyecto_id ? `<br><small class="text-primary fw-semibold">${htmlEncode(row.proyecto_id)}</small>` : '';
                    return `<div><span class="badge bg-dark bg-opacity-75">${htmlEncode(data)}</span>${py}</div>`;
                }
            },
            {
                data: 'nombre_solicita',
                render: function (data, type, row) {
                    const sol = data ? `<div><small class="text-muted">Sol:</small> <strong>${htmlEncode(data)}</strong></div>` : '';
                    const ent = row.usuario_entrega_nombre ? `<div><small class="text-muted">Ent:</small> ${htmlEncode(row.usuario_entrega_nombre)}</div>` : '';
                    return `<div>${sol || '-'}${ent}</div>`;
                }
            },
            {
                data: 'persona_recibe',
                render: function (data, type, row) {
                    const tieneFirma = (parseInt(row.tiene_firma) === 1);
                    if (tieneFirma) {
                        const nombre = data || row.usuario_recibe_nombre || 'Registrado';
                        const fch = row.fch_usuario_recibe ? `<br><small class="text-muted">${row.fch_usuario_recibe}</small>` : '';
                        return `<div><span class="badge bg-success bg-opacity-15 text-success border border-success px-2 py-1"><i class="fa-solid fa-signature me-1"></i>${htmlEncode(nombre)}</span>${fch}</div>`;
                    }
                    return `<span class="badge bg-warning bg-opacity-15 text-dark border border-warning px-2 py-1"><i class="fa-solid fa-clock me-1"></i>Pendiente</span>`;
                }
            },
            {
                data: 'total_partidas',
                className: 'text-center',
                render: function (data, type, row) {
                    const part = parseInt(data) || 0;
                    const pzs = parseFloat(row.total_piezas) || 0;
                    return `
                        <div>
                            <span class="badge bg-secondary me-1">${part} part.</span>
                            <span class="badge bg-info text-dark">${pzs} pzs.</span>
                        </div>
                    `;
                }
            }
        ],
        rowCallback: function (row, data) {
            if (selectedNotaId && data.id === selectedNotaId) {
                $(row).addClass('selected-row');
            }
            $(row).css('cursor', 'pointer');
            $(row).off('click').on('click', function () {
                cargarDetalleNota(data.id);
            });
        }
    });
}

/*==================================================================
[ 2. Obtención y Control de Filtros ]
==================================================================*/

function obtenerValoresFiltrosNotas() {
    return {
        fecha_inicio: $('#txtFiltroFechaInicio').val() || '',
        fecha_fin: $('#txtFiltroFechaFin').val() || '',
        busqueda: $('#txtFiltroBusqueda').val() || ''
    };
}

let filtroKpiNotas = 'pendientes_firma';
let valorKpiNota = '';

// Mismos criterios que getKpisNotasSalida. Sin firma solo cuenta notas no canceladas.
function coincideKpiNota(nota) {
    switch (filtroKpiNotas) {
        case 'folio': return String(nota.id) === valorKpiNota;
        case 'cliente': return nota.estatus === 'CONTABILIZADA' &&
            (nota.nombre_cliente || 'PÚBLICO GENERAL') === valorKpiNota;
        case 'almacen': return nota.estatus === 'CONTABILIZADA' &&
            (nota.almacen_origen || nota.ccvealmacen) === valorKpiNota;
        case 'en_proceso': return nota.estatus === 'EN PROCESO';
        case 'contabilizadas': return nota.estatus === 'CONTABILIZADA';
        case 'canceladas': return nota.estatus === 'CANCELADA';
        case 'con_firma': return Number(nota.tiene_firma) === 1;
        case 'pendientes_firma': return nota.estatus !== 'CANCELADA' && Number(nota.tiene_firma) === 0;
        default: return true;
    }
}

function seleccionarKpiNota(clave, grupo = '') {
    valorKpiNota = grupo;
    filtroKpiNotas = clave;
    const todos = clave === 'total_notas';
    document.querySelectorAll('[data-kpi-nota]').forEach(boton => {
        const activo = boton.dataset.kpiNota === clave && (boton.dataset.grupo || '') === grupo;
        boton.setAttribute('aria-pressed', String(activo));
        if (activo) document.getElementById('estadoKpiNotas').textContent =
            todos ? '' : 'Filtro rápido: ' + (clave === 'folio' ? 'Folio: ' + boton.textContent.trim() : grupo
                ? 'Contabilizadas · ' + (clave === 'cliente' ? 'Cliente: ' : 'Almacén: ') + grupo
                : boton.textContent.trim());
    });
    document.getElementById('quitarKpiNotas').hidden = todos;
}

function iniciarFiltrosKpiNotas() {
    $.fn.dataTable.ext.search.push((settings, data, index, nota) =>
        settings.nTable.id !== 'tableNotasSalida' || coincideKpiNota(nota));
    seleccionarKpiNota(filtroKpiNotas);
    // El análisis se vuelve a generar con cada consulta.
    document.querySelector('.notas-page').addEventListener('click', event => {
        const boton = event.target.closest('[data-kpi-nota], #quitarKpiNotas');
        if (!boton) return;
        const clave = boton.dataset.kpiNota;
        const grupo = boton.dataset.grupo || '';
        if (!clave || (clave === filtroKpiNotas && grupo === valorKpiNota)) {
            seleccionarKpiNota('total_notas');
        } else {
            seleccionarKpiNota(clave, grupo);
        }
        cerrarPanelDetalleNota();
        // Una búsqueda local previa podría ocultar la nota elegida.
        if (filtroKpiNotas === 'folio') {
            tableNotas.search('');
            tableNotas.columns().search('');
            $(tableNotas.table().header()).find('.lfm-dt-filters input, .lfm-dt-filters select').val('');
        }
        tableNotas.draw();
        requestAnimationFrame(() => {
            const panel = document.getElementById('tableNotasSalida').closest('.lfm-panel');
            let margen = 12;
            document.querySelectorAll('header.header, .notas-page > .page-header').forEach(barra => {
                if (['fixed', 'sticky'].includes(getComputedStyle(barra).position)) {
                    margen = Math.max(margen, barra.getBoundingClientRect().bottom + 12);
                }
            });
            const fila = filtroKpiNotas === 'folio' ? tableNotas.row({ search: 'applied' }).node() : null;
            const destino = fila && fila.getBoundingClientRect().bottom - panel.getBoundingClientRect().top > window.innerHeight - margen
                ? fila : panel;
            window.scrollTo({
                top: Math.max(0, window.scrollY + destino.getBoundingClientRect().top - margen),
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'
            });
        });
    });
}

function ejecutarBusquedaNotas() {
    seleccionarKpiNota('total_notas');
    if (tableNotas) {
        tableNotas.ajax.reload();
    }
}

function limpiarFiltrosNotas() {
    document.getElementById('formFiltrosNotas').reset();
    ejecutarBusquedaNotas();
}

/*==================================================================
[ 3. Actualización de Tarjetas KPI y Dashboard Ejecutivo ]
==================================================================*/

function actualizarKpisNotas(kpis) {
    if (!kpis) return;

    $('#kpi_total_notas').text(kpis.total_notas || 0);
    $('#kpi_contabilizadas').text(kpis.contabilizadas || 0);
    $('#kpi_en_proceso').text(kpis.en_proceso || 0);
    $('#kpi_canceladas').text(kpis.canceladas || 0);
    $('#kpi_con_firma').text(kpis.con_firma || 0);
    $('#kpi_pendientes_firma').text(kpis.pendientes_firma || 0);
}

function actualizarAnalisisNotas(analisis) {
    if (!analisis) return;

    // Badge alertas
    const totalAlertas = analisis.total_atencion || 0;
    const badgeAlertas = $('#badge_alertas_almacen');
    badgeAlertas.html(`<i class="fa-solid fa-bell me-1"></i> ${totalAlertas} Salidas Requieren Atención`);
    if (totalAlertas > 0) {
        badgeAlertas.removeClass('bg-light text-muted').addClass('bg-warning-lighten text-dark border-warning');
    } else {
        badgeAlertas.removeClass('bg-warning-lighten text-dark border-warning').addClass('bg-light text-muted');
    }

    // Top Clientes
    const listClientes = $('#list_top_clientes_notas');
    listClientes.empty();
    if (analisis.top_clientes && analisis.top_clientes.length > 0) {
        analisis.top_clientes.forEach(function (c) {
            listClientes.append(`
                <li class="border-bottom"><button type="button" class="d-flex w-100 justify-content-between align-items-center py-1"
                    data-kpi-nota="cliente" data-grupo="${htmlEncode(c.nombre)}"
                    aria-controls="tableNotasSalida" aria-pressed="false">
                    <span class="text-truncate me-2 fw-semibold" title="${htmlEncode(c.nombre)}">${htmlEncode(c.nombre)}</span>
                    <span class="badge bg-primary rounded-pill">${c.notas} ${c.notas === 1 ? 'contabilizada' : 'contabilizadas'}</span>
                </button></li>
            `);
        });
    } else {
        listClientes.append('<li class="text-muted fst-italic py-1">Sin notas contabilizadas</li>');
    }

    // Top Almacenes
    const listAlmacenes = $('#list_top_almacenes_notas');
    listAlmacenes.empty();
    if (analisis.top_almacenes && analisis.top_almacenes.length > 0) {
        analisis.top_almacenes.forEach(function (a) {
            listAlmacenes.append(`
                <li class="border-bottom"><button type="button" class="d-flex w-100 justify-content-between align-items-center py-1"
                    data-kpi-nota="almacen" data-grupo="${htmlEncode(a.nombre)}"
                    aria-controls="tableNotasSalida" aria-pressed="false">
                    <span class="text-truncate me-2 fw-semibold" title="${htmlEncode(a.nombre)}">${htmlEncode(a.nombre)}</span>
                    <span class="badge bg-secondary rounded-pill">${a.notas} ${a.notas === 1 ? 'contabilizada' : 'contabilizadas'}</span>
                </button></li>
            `);
        });
    } else {
        listAlmacenes.append('<li class="text-muted fst-italic py-1">Sin notas contabilizadas</li>');
    }



    // Salidas que requieren atención
    const listAlertas = $('#list_alertas_notas');
    listAlertas.empty();
    if (analisis.alertas_atencion && analisis.alertas_atencion.length > 0) {
        analisis.alertas_atencion.forEach(function (al) {
            const motivo = (parseInt(al.tiene_firma) === 0) ? 'Sin firma' : 'En proceso';
            listAlertas.append(`
                <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                    <div>
                        <button type="button" class="text-primary fw-semibold text-decoration-underline"
                            data-kpi-nota="folio" data-grupo="${htmlEncode(String(al.id))}"
                            aria-controls="tableNotasSalida" aria-pressed="false">${htmlEncode(al.folio)}</button>
                        <small class="text-muted d-block">${htmlEncode(al.cliente)}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-warning text-dark">${motivo}</span>
                        <small class="text-muted d-block">${al.dias} días</small>
                    </div>
                </li>
            `);
        });
    } else {
        listAlertas.append('<li class="text-success fw-semibold py-1"><i class="fa-solid fa-circle-check me-1"></i> ¡Todas las salidas al día con firma!</li>');
    }
    if (filtroKpiNotas === 'folio' && !(analisis.alertas_atencion || []).some(al => String(al.id) === valorKpiNota)) {
        seleccionarKpiNota('total_notas');
    } else {
        seleccionarKpiNota(filtroKpiNotas, valorKpiNota);
    }
}

/*==================================================================
[ 4. Detalle Completo de la Nota de Salida ]
==================================================================*/

function cargarDetalleNota(id) {
    selectedNotaId = id;

    // Resaltar fila seleccionada en tabla
    $('#tableNotasSalida tbody tr').removeClass('selected-row');

    $.ajax({
        url: base_url + '/almacen/getNotaSalidaDetalle',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (res) {
            if (!res.status || !res.header) {
                alertaPersonalizada('warning', 'Atención', res.msg || 'No se pudo cargar el detalle.');
                return;
            }

            const h = res.header;
            const partidas = res.partidas || [];

            // Título y badges
            $('#det_folio_title').text(h.folio || '-');
            $('#det_folio').text(h.folio || '-');
            $('#det_fecha').text(h.fecha || '-');
            $('#det_almacen_origen').text(h.almacen_origen || h.ccvealmacen || '-');
            $('#det_almacen_destino').text(h.almacen_destino || h.ccvealmacenDestino || '-');
            $('#det_cliente').text(h.nombre_cliente || 'PÚBLICO GENERAL');
            $('#det_proyecto').text(h.proyecto_titulo ? `${h.proyecto_id} - ${h.proyecto_titulo}` : (h.proyecto_id || '-'));
            $('#det_tipo_docto').text(h.tipo_docto_almacen || 'Salida');
            $('#det_num_docto').text(h.num_documento_salida || 'Sin referencia');
            $('#det_solicita').text(h.nombre_solicita || '-');
            $('#det_entrega').text(h.usuario_entrega_nombre || '-');

            // Badge estatus
            const est = (h.estatus || '').toUpperCase();
            let estHtml = '';
            if (est === 'CONTABILIZADA') {
                estHtml = `<span class="badge-status-contabilizada"><i class="fa-solid fa-check-double"></i> Contabilizada</span>`;
            } else if (est === 'EN PROCESO') {
                estHtml = `<span class="badge-status-en-proceso"><i class="fa-solid fa-hourglass-half"></i> En Proceso</span>`;
            } else if (est === 'CANCELADA') {
                estHtml = `<span class="badge-status-cancelada"><i class="fa-solid fa-ban"></i> Cancelada</span>`;
            }
            $('#det_estatus_badge').html(estHtml);

            // Badge y sección de firma
            const tieneFirma = (parseInt(h.tiene_firma) === 1);
            let firmaBadge = '';
            let btnFirmarDetalle = '';

            if (tieneFirma) {
                firmaBadge = `<span class="badge bg-success bg-opacity-25 text-success border border-success"><i class="fa-solid fa-signature me-1"></i> Firmado</span>`;
                $('#det_persona_recibe').text(h.persona_recibe || h.usuario_recibe_nombre || 'Receptor registrado');
                $('#det_fecha_firma').text(h.fch_usuario_recibe || '-');

                if (h.firma_recibe && h.firma_recibe.length > 50) {
                    $('#container_firma_preview').html(`
                        <img src="${h.firma_recibe}" alt="Firma Digital" class="signature-img-preview img-fluid" style="max-height: 120px;">
                    `);
                } else {
                    $('#container_firma_preview').html('<span class="text-success fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Firma estampada en sistema</span>');
                }
            } else {
                firmaBadge = `<span class="badge bg-warning bg-opacity-25 text-dark border border-warning"><i class="fa-solid fa-clock me-1"></i> Pendiente de Firma</span>`;
                $('#det_persona_recibe').text('Pendiente');
                $('#det_fecha_firma').text('No registrada');
                $('#container_firma_preview').html('<span class="text-muted fst-italic"><i class="fa-solid fa-pen-nib me-1"></i> Sin firma digital aún</span>');

                if (est !== 'CANCELADA') {
                    btnFirmarDetalle = `
                        <button type="button" class="btn btn-sm btn-success fw-bold px-3 shadow-sm" onclick="abrirModalFirmaNota(${h.id});">
                            <i class="fa-solid fa-signature me-1"></i> Registrar Firma de Entrega
                        </button>
                    `;
                }
            }
            $('#det_firma_badge').html(firmaBadge);
            $('#container_btn_firmar_detalle').html(btnFirmarDetalle);

            // Llenar tabla de partidas
            const tbody = $('#tbodyPartidasNota');
            tbody.empty();
            if (partidas && partidas.length > 0) {
                let idx = 1;
                partidas.forEach(function (p) {
                    const cant = parseFloat(p.cantidad) || 0;
                    const costo = parseFloat(p.costo_unitario) || 0;
                    const imp = parseFloat(p.importe) || 0;

                    tbody.append(`
                        <tr>
                            <td class="text-center fw-bold">${idx++}</td>
                            <td class="text-center">${htmlEncode(p.clave || '-')}</td>
                            <td class="text-center text-primary fw-bold">${htmlEncode(p.ccn || '-')}</td>
                            <td>${htmlEncode(p.descripcion || '-')}</td>
                            <td class="text-center fw-bold text-dark">${cant}</td>
                            <td class="text-center text-muted">${htmlEncode(p.unidad || 'pza')}</td>
                            <td class="text-center">${htmlEncode(p.lote || '-')}</td>
                            <td class="text-center">${htmlEncode(p.serie || '-')}</td>
                            <td class="text-end">$${costo.toLocaleString('es-MX', { minimumFractionDigits: 2 })}</td>
                            <td class="text-end fw-bold">$${imp.toLocaleString('es-MX', { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `);
                });
            } else {
                tbody.append('<tr><td colspan="10" class="text-center text-muted py-3">No hay partidas registradas en el detalle de esta salida.</td></tr>');
            }

            // Mostrar panel y scroll suave
            $('#panelDetalleNota').slideDown(250);
            $('html, body').animate({
                scrollTop: $('#panelDetalleNota').offset().top - 80
            }, 300);
        },
        error: function (xhr, status, error) {
            console.error('[Error Cargar Detalle]', xhr.status, xhr.responseText);
            alertaPersonalizada('error', 'Error', 'No fue posible comunicarse con el servidor.');
        }
    });
}

function cerrarPanelDetalleNota() {
    $('#panelDetalleNota').slideUp(200);
    $('#tableNotasSalida tbody tr').removeClass('selected-row');
    selectedNotaId = null;
}

/*==================================================================
[ 5. Signature Pad y Modal de Firma Digital ]
==================================================================*/

function initSignaturePadNota() {
    canvasNota = document.getElementById('canvasFirmaDigitalNota');
    if (!canvasNota) return;

    ctxNota = canvasNota.getContext('2d');
    ctxNota.lineWidth = 2.5;
    ctxNota.lineCap = 'round';
    ctxNota.lineJoin = 'round';
    ctxNota.strokeStyle = '#0f172a';

    function getCoords(e) {
        const rect = canvasNota.getBoundingClientRect();
        const scaleX = canvasNota.width / rect.width;
        const scaleY = canvasNota.height / rect.height;

        let clientX = e.clientX;
        let clientY = e.clientY;

        if (e.touches && e.touches.length > 0) {
            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;
        }

        return {
            x: (clientX - rect.left) * scaleX,
            y: (clientY - rect.top) * scaleY
        };
    }

    // Mouse events
    canvasNota.addEventListener('mousedown', function (e) {
        isDrawingNota = true;
        hasSignatureNota = true;
        const coords = getCoords(e);
        lastXNota = coords.x;
        lastYNota = coords.y;
    });

    canvasNota.addEventListener('mousemove', function (e) {
        if (!isDrawingNota) return;
        const coords = getCoords(e);
        ctxNota.beginPath();
        ctxNota.moveTo(lastXNota, lastYNota);
        ctxNota.lineTo(coords.x, coords.y);
        ctxNota.stroke();
        lastXNota = coords.x;
        lastYNota = coords.y;
    });

    canvasNota.addEventListener('mouseup', function () {
        isDrawingNota = false;
    });

    canvasNota.addEventListener('mouseleave', function () {
        isDrawingNota = false;
    });

    // Touch events
    canvasNota.addEventListener('touchstart', function (e) {
        e.preventDefault();
        isDrawingNota = true;
        hasSignatureNota = true;
        const coords = getCoords(e);
        lastXNota = coords.x;
        lastYNota = coords.y;
    }, { passive: false });

    canvasNota.addEventListener('touchmove', function (e) {
        e.preventDefault();
        if (!isDrawingNota) return;
        const coords = getCoords(e);
        ctxNota.beginPath();
        ctxNota.moveTo(lastXNota, lastYNota);
        ctxNota.lineTo(coords.x, coords.y);
        ctxNota.stroke();
        lastXNota = coords.x;
        lastYNota = coords.y;
    }, { passive: false });

    canvasNota.addEventListener('touchend', function (e) {
        e.preventDefault();
        isDrawingNota = false;
    }, { passive: false });
}

function limpiarCanvasFirmaNota() {
    if (ctxNota && canvasNota) {
        ctxNota.clearRect(0, 0, canvasNota.width, canvasNota.height);
        hasSignatureNota = false;
    }
}

function initSelectUsuarioRecibeNota() {
    const sel = document.getElementById('selectUsuarioRecibeNota');
    const containerOtro = document.getElementById('containerNombreRecibeOtroNota');
    const inputOtro = document.getElementById('inputNombreRecibeOtroNota');

    if (!sel) return;

    sel.addEventListener('change', function () {
        if (sel.value === '__OTRO__') {
            if (containerOtro) containerOtro.style.display = 'block';
            if (inputOtro) inputOtro.focus();
        } else {
            if (containerOtro) containerOtro.style.display = 'none';
            if (inputOtro) inputOtro.value = '';
        }
    });
}

function abrirModalFirmaNota(notaId) {
    limpiarCanvasFirmaNota();

    $('#modal_nota_id').val(notaId);
    $('#selectUsuarioRecibeNota').val('').trigger('change');
    $('#inputNombreRecibeOtroNota').val('');

    // Consultar datos de la nota para resumen en modal
    $.ajax({
        url: base_url + '/almacen/getNotaSalidaDetalle',
        type: 'POST',
        data: { id: notaId },
        dataType: 'json',
        success: function (res) {
            if (!res.status || !res.header) {
                alertaPersonalizada('error', 'Error', res.msg || 'No se pudieron consultar los datos de la nota.');
                return;
            }

            const h = res.header;
            const partidas = res.partidas || [];

            $('#modal_folio_nota').text(h.folio || '-');
            $('#modal_cliente_nota').text(h.nombre_cliente || 'PÚBLICO GENERAL');
            $('#modal_fecha_nota').text(h.fecha || '-');
            $('#modal_almacen_nota').text(h.almacen_origen || h.ccvealmacen || '-');
            $('#modal_num_docto_nota').text(h.num_documento_salida || 'Sin referencia');

            // Partidas resumen
            const tbody = $('#modal_tbody_partidas_nota');
            tbody.empty();
            if (partidas.length > 0) {
                let idx = 1;
                partidas.forEach(function (p) {
                    tbody.append(`
                        <tr>
                            <td class="text-center">${idx++}</td>
                            <td><strong>${htmlEncode(p.descripcion || p.clave)}</strong></td>
                            <td class="text-center fw-bold">${parseFloat(p.cantidad) || 0}</td>
                            <td class="text-center text-muted">${htmlEncode(p.unidad || 'pza')}</td>
                        </tr>
                    `);
                });
            } else {
                tbody.append('<tr><td colspan="4" class="text-center text-muted py-2">Sin partidas</td></tr>');
            }

            // Si la nota ya tenía un receptor sugerido en `cRecibeNotaExterna` o `ccveusuarioRecibe`
            if (h.ccveusuarioRecibe && $(`#selectUsuarioRecibeNota option[value="${h.ccveusuarioRecibe}"]`).length > 0) {
                $('#selectUsuarioRecibeNota').val(h.ccveusuarioRecibe).trigger('change');
            } else if (h.persona_recibe) {
                $('#selectUsuarioRecibeNota').val('__OTRO__').trigger('change');
                $('#inputNombreRecibeOtroNota').val(h.persona_recibe);
            }

            const modalEl = document.getElementById('modalRegistrarFirmaNota');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        error: function (xhr, status, error) {
            btnFirmar.prop('disabled', false).html('<i class="fa-solid fa-pen-nib me-1"></i> Firmar Salida');
            console.error('[Error Consultar Nota]', xhr.status, xhr.responseText);
            alertaPersonalizada('error', 'Error', 'No fue posible consultar la información de la nota.');
        }
    });
}

function guardarFirmaNota() {
    const notaId = $('#modal_nota_id').val();
    const selVal = $('#selectUsuarioRecibeNota').val();
    let nombreRecibe = '';
    let usuarioRecibe = '';

    if (!selVal) {
        alertaPersonalizada('warning', 'Atención', 'Debe seleccionar o especificar la persona que recibe la salida.');
        return;
    }

    if (selVal === '__OTRO__') {
        nombreRecibe = $.trim($('#inputNombreRecibeOtroNota').val());
        usuarioRecibe = nombreRecibe;
        if (!nombreRecibe) {
            alertaPersonalizada('warning', 'Atención', 'Debe ingresar el nombre del receptor externo.');
            $('#inputNombreRecibeOtroNota').focus();
            return;
        }
    } else {
        usuarioRecibe = selVal;
        const opt = $(`#selectUsuarioRecibeNota option[value="${selVal}"]`);
        nombreRecibe = opt.data('nombre') || opt.text();
    }

    if (!hasSignatureNota || !canvasNota) {
        alertaPersonalizada('warning', 'Atención', 'Debe dibujar la firma digital de conformidad en el recuadro antes de confirmar.');
        return;
    }

    const firmaBase64 = canvasNota.toDataURL('image/png');
    if (!firmaBase64 || firmaBase64.length < 150) {
        alertaPersonalizada('warning', 'Atención', 'El trazo de la firma es demasiado corto. Por favor firme adecuadamente.');
        return;
    }

    // Preparar FormData con soporte Blob multipart
    // IMPORTANTE: Se envía únicamente 'firma_file' como archivo binario (Blob)
    // para evitar que ModSecurity / WAF en producción bloquee la petición con HTTP 403 Forbidden
    const formData = new FormData();
    formData.append('nota_id', notaId);
    formData.append('nombre_recibe', nombreRecibe);
    formData.append('usuario_recibe', usuarioRecibe);

    try {
        const blobFirma = dataURLtoBlob(firmaBase64);
        formData.append('firma_file', blobFirma, `firma_nota_${notaId}_${Date.now()}.png`);
    } catch (e) {
        console.warn('Fallback a firma_base64 en texto:', e);
        formData.append('firma_base64', firmaBase64);
    }

    enviarRegistroFirma(formData);
}

function enviarRegistroFirma(formData) {
    const btnConfirmar = $('#btnConfirmarGuardarFirmaNota');
    btnConfirmar.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Guardando...');

    $.ajax({
        url: base_url + '/almacen/guardarFirmaNotaSalida',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function (res) {
            btnConfirmar.prop('disabled', false).html('<i class="fa-solid fa-check me-1"></i> Confirmar y Guardar Firma');

            if (res && res.status) {
                const modalEl = document.getElementById('modalRegistrarFirmaNota');
                if (modalEl) {
                    if (document.activeElement) document.activeElement.blur();
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }

                if (typeof alerta_success === 'function') {
                    alerta_success({
                        mostrar_mensaje: true,
                        tiempo: 3000,
                        mensaje: res.msg || '¡Firma digital registrada con éxito!'
                    }, "");
                } else {
                    alertaPersonalizada('success', '¡Firma Registrada!', res.msg || '¡Firma digital registrada con éxito!');
                }

                // Recargar tabla principal
                if (tableNotas) {
                    tableNotas.ajax.reload(null, false);
                }

                // Si el panel de detalle estaba abierto en esta nota, recargarlo
                const currentId = parseInt($('#modal_nota_id').val());
                if (selectedNotaId && selectedNotaId === currentId) {
                    cargarDetalleNota(currentId);
                }
            } else {
                if (typeof alerta_error === 'function') {
                    alerta_error({
                        mostrar_mensaje: true,
                        tiempo: 4500,
                        mensaje: (res && res.msg) ? res.msg : 'No se pudo guardar la firma.'
                    }, "");
                } else {
                    alertaPersonalizada('error', 'Atención', (res && res.msg) ? res.msg : 'No se pudo guardar la firma.');
                }
            }
        },
        error: function (xhr, status, error) {
            btnConfirmar.prop('disabled', false).html('<i class="fa-solid fa-check me-1"></i> Confirmar y Guardar Firma');
            console.error('[Error Guardar Firma]', xhr.status, xhr.responseText);

            let errMsg = 'Error de comunicación con el servidor al registrar la firma.';
            if (xhr.responseJSON && xhr.responseJSON.msg) {
                errMsg = xhr.responseJSON.msg;
            } else if (xhr.status === 403) {
                errMsg = 'Acceso denegado (403). La solicitud fue rechazada por el servidor o expiró la sesión.';
            } else if (xhr.status === 413) {
                errMsg = 'El tamaño de la firma excede el límite permitido por el servidor (413).';
            } else if (xhr.status === 500) {
                errMsg = 'Ocurrió un error interno en el servidor (500) al procesar la firma.';
            }

            if (typeof alerta_error === 'function') {
                alerta_error({
                    mostrar_mensaje: true,
                    tiempo: 5000,
                    mensaje: errMsg
                }, "");
            } else {
                alertaPersonalizada('error', 'Error al Guardar Firma', errMsg);
            }
        }
    });
}

/*==================================================================
[ 6. Utilidades Generales ]
==================================================================*/

function htmlEncode(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

/**
 * Convierte una cadena dataURL base64 a Blob binario
 */
function dataURLtoBlob(dataurl) {
    const arr = dataurl.split(',');
    const mime = (arr[0].match(/:(.*?);/) || ['', 'image/png'])[1];
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);
    while (n--) {
        u8arr[n] = bstr.charCodeAt(n);
    }
    return new Blob([u8arr], { type: mime });
}

/**
 * Muestra alertas estándar del sistema usando mensajeAlertaModal o fallback
 */
function alertaPersonalizada(tipo, titulo, mensaje) {
    if (typeof mensajeAlertaModal === 'function') {
        let iconType = 'info';
        let iconHtml = typeof iconMensajeInfo !== 'undefined' ? iconMensajeInfo : '';

        if (tipo === 'error' || tipo === 'danger') {
            iconType = 'error';
            iconHtml = typeof iconMensajeError !== 'undefined' ? iconMensajeError : '';
        } else if (tipo === 'warning') {
            iconType = 'warning';
            iconHtml = typeof iconMensajeWarning !== 'undefined' ? iconMensajeWarning : '';
        } else if (tipo === 'success') {
            iconType = 'success';
            iconHtml = typeof iconMensajeSuccess !== 'undefined' ? iconMensajeSuccess : '';
        }

        mensajeAlertaModal({
            icon: iconType,
            title: iconHtml + ' ' + (titulo || '¡Atención!'),
            text: mensaje,
            textButton: 'Cerrar',
            timer: 3500
        });
    } else if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
        Swal.fire(titulo || '¡Atención!', mensaje, tipo || 'info');
    } else {
        alert((titulo ? titulo + ': ' : '') + mensaje);
    }
}
