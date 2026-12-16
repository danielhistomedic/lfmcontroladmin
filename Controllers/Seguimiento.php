<?php

/**
 * Controlador Seguimiento 
 * Módulo: Seguimiento de Órdenes de Compra Clientes
 */
class Seguimiento extends Controllers
{

    private $session;
    private $permisosMod;

    const prefijo_msj_error = "seguimiento";

    /**
     * Método Constructor de Controlador Seguimiento.
     * Inicializa Controllers::__construct.
     * Inicializa y valida datos de session.
     */
    public function __construct()
    {
        /*-------------------------------------------
        // [ Validación de Sesion antes de cargar modelos ]*/
        $this->session = new Session;
        if (!$this->session->getStatus()) {
            // Una llamada AJAX necesita un estado distinguible, no el HTML de Login.
            if (strcasecmp($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') === 0) {
                http_response_code(401);
                header('Content-Type: application/json; charset=UTF-8');
                header('Cache-Control: no-store');
                header('X-LFM-Session: expired');
                exit(json_encode(['respuesta' => 'error', 'codigo' => 'SESSION_REQUIRED']));
            }
            $this->session->redirect('login');
            exit; // La redirección no detiene el despacho del endpoint por sí sola.
        }
        parent::__construct();
    }

    /**
     * Carga la Vista Ordenes Cliente. 
     * URL: /seguimiento/ordenesCliente
     */
    public function ordenesCliente()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];

            // Valida si tiene acceso a la pagina.
            if (empty($this->permisosMod['r'])) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_SEGUIMIENTO_ORDENES_CLIENTE);

            // Asigna los permisos de Módulo y SideBar
            $data['permisos']    = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            //Datos de Usuario en Sesión.
            $data['empresa_id']            = $this->session->get('empresa_id');
            $data['sucursal_id']           = $this->session->get('sucursal_id');
            $data['theme']                 = $this->session->get('theme');
            $data['usuario']['nombre_solo'] = $this->session->get('nombre_solo');
            $data['usuario']['email']      = $this->session->get('email');
            $data['usuario']['rol']        = $this->session->get('rol');
            $data['usuario']['rol_id']     = $this->session->get('rol_id');
            $data['usuario']['ccveusuario'] = $this->session->get('ccveusuario');

            // Configuracion
            $configuracion_model = new ConfiguracionModel;
            $configuracion_model->setEmpresaId($data['empresa_id']);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            //Id de Menu para script de Permisos de Boton exportar a Excel
            $data['menu'] = MOD_SEGUIMIENTO_ORDENES_CLIENTE;

            //Header
            $data['page_title']        = !empty($menu['name'])        ? $menu['name']        : 'Seguimiento Órdenes Cliente';
            $data['meta_description']  = !empty($menu['descripcion']) ? $menu['descripcion'] : 'Seguimiento de órdenes de compra de clientes';
            $data['meta_keywords']     = !empty($menu['tags'])        ? $menu['tags']        : 'seguimiento, ordenes, clientes, ventas';

            //Form Principal
            $data['icon_form_title']  = !empty($menu['icon_form_title']) ? $menu['icon_form_title'] : '<i class="fa-regular fa-cart-shopping-fast fa-fw text-primary"></i>';
            $data['page_form_title']  = $data['icon_form_title'] . (!empty($menu['form_title']) ? $menu['form_title'] : ' Órdenes de Compra Clientes');

            //Breadcrumb
            $data['page_breadcrumb']     = 'Seguimiento / Órdenes de Compra Clientes';
            $data['page_card_title']     = !empty($menu['card_title']) ? $menu['card_title'] : 'Órdenes de Compra Clientes';
            $data['page_card_description'] = $data['meta_description'];

            //JS Principal
            $data['page_functions_js'] = !empty($menu['js']) ? $menu['js'] : 'ordenes_cliente.js';

            //Call Vista
            $this->views->getView($this, 'ordenes_cliente', $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Carga la Vista Proyecto de Venta. 
     * URL: /seguimiento/proyectoVenta
     */
    public function proyectoVenta()
    {

        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PROYECTO_VENTA] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];

            // Valida si tiene acceso a la pagina.
            if (empty($this->permisosMod['r'])) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_SEGUIMIENTO_PROYECTO_VENTA);

            // Asigna los permisos de Módulo y SideBar
            $data['permisos']    = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            //Datos de Usuario en Sesión.
            $data['empresa_id']            = $this->session->get('empresa_id');
            $data['sucursal_id']           = $this->session->get('sucursal_id');
            $data['theme']                 = $this->session->get('theme');
            $data['usuario']['nombre_solo'] = $this->session->get('nombre_solo');
            $data['usuario']['email']      = $this->session->get('email');
            $data['usuario']['rol']        = $this->session->get('rol');
            $data['usuario']['rol_id']     = $this->session->get('rol_id');
            $data['usuario']['ccveusuario'] = $this->session->get('ccveusuario');

            // Configuracion
            $configuracion_model = new ConfiguracionModel;
            $configuracion_model->setEmpresaId($data['empresa_id']);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            //Id de Menu para script de Permisos
            $data['menu'] = MOD_SEGUIMIENTO_PROYECTO_VENTA;

            //Header
            $data['page_title']        = !empty($menu['name'])        ? $menu['name']        : 'Proyecto de Venta';
            $data['meta_description']  = !empty($menu['descripcion']) ? $menu['descripcion'] : 'Seguimiento por proyecto de venta';
            $data['meta_keywords']     = !empty($menu['tags'])        ? $menu['tags']        : 'seguimiento, proyecto, venta, proyectos';

            //Form Principal
            $data['icon_form_title']  = !empty($menu['icon_form_title']) ? $menu['icon_form_title'] : '<i class="fa-sharp fa-light fa-diagram-project text-primary me-2"></i>';
            $data['page_form_title']  = $data['icon_form_title'] . (!empty($menu['form_title']) ? $menu['form_title'] : ' Proyecto de Venta');

            //Breadcrumb
            $data['page_breadcrumb']       = 'Seguimiento / Proyecto de Venta';
            $data['page_card_title']       = !empty($menu['card_title']) ? $menu['card_title'] : 'Proyecto de Venta';
            $data['page_card_description'] = $data['meta_description'];

            //JS Principal
            $data['page_functions_js'] = !empty($menu['js']) ? $menu['js'] : 'proyecto_venta.js';

            //Call Vista
            $this->views->getView($this, 'proyecto_venta', $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Unifica fechas de OCC/calendario y Proyecto antes de consultar MySQL.
     * Acepta dd/mm/aaaa e ISO por compatibilidad; el número de orden omite el periodo.
     * @param string $inicio Fecha opcional de inicio.
     * @param string $fin Fecha opcional de fin.
     * @param string $orden Número de orden independiente del periodo.
     * @param bool $permitirParcial Admite un solo extremo para los filtros de Proyecto; OCC conserva ambos.
     * @return array{0:string,1:string} Fechas ISO; ambas vacías sin periodo o al buscar una orden.
     * @throws \InvalidArgumentException Si falta una fecha obligatoria, no existe o el rango está invertido.
     */
    private function normalizarPeriodoOrdenesCliente(string $inicio, string $fin, string $orden, bool $permitirParcial = false): array
    {
        if (trim($orden) !== '') return ['', ''];
        $inicio = trim($inicio);
        $fin = trim($fin);
        if ($inicio === '' && $fin === '') return ['', ''];
        $fechas = [];
        foreach ([$inicio, $fin] as $valor) {
            if ($permitirParcial && $valor === '') { $fechas[] = ''; continue; }
            $formato = preg_match('/^\d{2}\/\d{2}\/\d{4}$/D', $valor) ? 'd/m/Y' : 'Y-m-d';
            $fecha = \DateTimeImmutable::createFromFormat('!' . $formato, $valor);
            if (!$fecha || $fecha->format($formato) !== $valor || (int)$fecha->format('Y') < 1000) {
                throw new \InvalidArgumentException('Ingresa fechas válidas y completas en formato dd/mm/aaaa.');
            }
            $fechas[] = $fecha->format('Y-m-d');
        }
        if ($fechas[0] !== '' && $fechas[1] !== '' && $fechas[0] > $fechas[1]) {
            throw new \InvalidArgumentException('La fecha fin debe ser igual o posterior a la fecha inicio.');
        }
        return $fechas;
    }

    /** Identidad de vendedor obligatoria para rol 4; nunca ampliar alcance por sesión incompleta.
     * @return string|null Clave del vendedor, '' para otros roles, null para acceso inválido.
     */
    private function vendedorProyectoSeguimiento(): ?string
    {
        if (!$this->session->getStatus()) return null;
        if ((int)$this->session->get('rol_id') !== 4) return '';
        $usuario = trim((string)($this->session->get('ccveusuario') ?? ''));
        return $usuario !== '' ? $usuario : null;
    }

    /** Omite costos de proveedor en todos los niveles del payload; no altera cantidades/folios. */
    private function retirarImportesProyecto(array $datos): array
    {
        $datos = $this->ocultarMontosProveedorVendedor($datos);
        foreach ($datos as &$valor) {
            if (is_array($valor)) $valor = $this->retirarImportesProyecto($valor);
        }
        unset($valor);
        return $datos;
    }

    /** IDs de catálogo (3 y 7), independientes de su posición visual en el checklist. */
    private function protegerChecklistProyectoVendedor(array $checklist): array
    {
        if ((int)$this->session->get('rol_id') !== 4) return $checklist;
        foreach ($checklist as &$paso) {
            if (in_array((int)($paso['id'] ?? 0), [3, 7], true)) {
                $paso = $this->retirarImportesProyecto($paso);
                $paso['importes_restringidos'] = true;
            }
        }
        unset($paso);
        return $checklist;
    }

    /** Reconoce documentos de proveedor por tabla real o etiqueta del origen del servidor. */
    private function origenProveedorProyecto(array $datos): bool
    {
        $tabla = (string)($datos['origen_tabla'] ?? '');
        if (in_array($tabla, ['tb_compras_cotizaciones', 'tb_compras_cotizaciones_detalle', 'tb_pedidos_proveedor', 'tb_pedidos_proveedor_detalle'], true)) return true;
        $etiqueta = (string)($datos['origen_etiqueta'] ?? '');
        return stripos($etiqueta, 'proveedor') !== false;
    }

    /** Solo costos de orígenes proveedor; las partidas de cliente/internas conservan importes. */
    private function protegerPartidasProyectoVendedor(array $datos): array
    {
        if ((int)$this->session->get('rol_id') !== 4) return $datos;
        if ($this->origenProveedorProyecto($datos)) {
            $datos = $this->retirarImportesProyecto($datos);
            $datos['importes_restringidos'] = true;
        } else {
            foreach (($datos['partidas'] ?? []) as $indice => $partida) {
                if ($this->origenProveedorProyecto($partida)) {
                    $datos['partidas'][$indice] = $this->retirarImportesProyecto($partida);
                    $datos['partidas'][$indice]['importes_restringidos'] = true;
                }
            }
        }
        return $datos;
    }

    /** Restricción también en la descarga: no basta con ocultar enlaces en la lista. */
    private function adjuntoProveedorProyectoRestringido(array $adjunto): bool
    {
        return (int)$this->session->get('rol_id') === 4 && in_array($adjunto['tabla_origen'] ?? '',
            ['tb_compras_cotizaciones_adjuntos', 'tb_pedidos_proveedor_adjuntos'], true);
    }

    /** Valida el ID numérico o cifrado utilizado también por el consumidor de OCC. */
    private function idProyectoSeguimiento($valor): int
    {
        if (!is_string($valor) && !is_int($valor)) return 0;
        $valor = trim((string)$valor);
        if ($valor === '' || strlen($valor) > 1024) return 0;
        if (!ctype_digit($valor)) {
            if (base64_decode($valor, true) === false) return 0;
            $valor = openssl_decrypt($valor, METHODENCRIPT, KEY);
        }
        return is_string($valor) && ctype_digit($valor) ? max(0, (int)$valor) : 0;
    }

    /** Autoriza el registro con el mismo alcance que el detalle principal.
     * @param int $venta_id Proyecto solicitado.
     * @param bool $compartido Permite lectura OCC solo para historial, adjuntos y descarga compartidos.
     * @return array Cabecera visible o [] sin permiso/propiedad; no revela proyectos ajenos.
     */
    private function proyectoVisibleSeguimiento(int $venta_id, bool $compartido = false): array
    {
        $usuario = $this->vendedorProyectoSeguimiento();
        $permisos = getPermisosGlobal();
        $lectura = !empty($permisos[MOD_SEGUIMIENTO_PROYECTO_VENTA]['r']);
        if ($compartido) $lectura = $lectura || !empty($permisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE]['r']);
        if ($venta_id <= 0 || $usuario === null || !$lectura) return [];
        return $this->model->getProyectoVentaById($venta_id, $usuario);
    }

    /** GET venta_id (numérico/cifrado) y archivo: solo archivos vinculados a un proyecto visible.
     * Requiere lectura Proyecto/OCC y alcance de vendedor. Responde archivo o HTTP 400/404/500.
     * PDF e imágenes raster conservan la vista previa; los demás tipos se descargan sin ejecutarse.
     */
    public function getArchivoProyecto()
    {
        try {
            $venta_id = $this->idProyectoSeguimiento($_GET['venta_id'] ?? '');
            $archivo = $_GET['archivo'] ?? '';
            if (!is_string($archivo) || $archivo === '' || strlen($archivo) > 255 ||
                preg_match('/[\x00-\x1F\x7F\\\\\/]/', $archivo) || basename($archivo) !== $archivo) {
                http_response_code(400);
                exit;
            }
            if (!$this->proyectoVisibleSeguimiento($venta_id, true)) {
                http_response_code(404);
                exit;
            }
            // El nombre por sí solo no autoriza: comprobar su vínculo en adjuntos o bitácora.
            $vinculado = false;
            foreach ($this->model->getAdjuntosProyectoVenta($venta_id) as $adjunto) {
                if (trim((string)($adjunto['archivo'] ?? '')) === $archivo) {
                    // Denegar incluso si el mismo nombre aparece en la bitácora.
                    if ($this->adjuntoProveedorProyectoRestringido($adjunto)) {
                        http_response_code(404);
                        exit;
                    }
                    $vinculado = true;
                }
            }
            if (!$vinculado) {
                foreach ((new VentasModel())->selectHistorialSeguimientoVenta($venta_id, true) as $nota) {
                    if (trim((string)($nota['archivo'] ?? '')) === $archivo) $vinculado = true;
                }
            }
            $directorio = realpath(dirname(__DIR__) . '/Assets/files/ventas');
            $ruta = $directorio ? realpath($directorio . DIRECTORY_SEPARATOR . $archivo) : false;
            if (!$vinculado || !$ruta || dirname($ruta) !== $directorio || !is_file($ruta) || !is_readable($ruta)) {
                http_response_code(404);
                exit;
            }
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($ruta) ?: 'application/octet-stream';
            $inline = in_array($mime, ['application/pdf','image/jpeg','image/png','image/gif','image/webp'], true);
            header('Content-Type: ' . $mime);
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: private, no-store');
            header("Content-Security-Policy: sandbox; default-src 'none'");
            header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . "; filename=\"adjunto\"; filename*=UTF-8''" . rawurlencode($archivo));
            header('Content-Length: ' . filesize($ruta));
            readfile($ruta);
            exit;
        } catch (\Throwable $error) {
            getLoggerSystem()->error('No se pudo servir un adjunto del seguimiento de proyecto.');
            http_response_code(500);
            exit;
        }
    }

    /**
     * Obtiene la lista de órdenes de clientes para llenar el DataTable.
     * POST fecha_ini/fecha_fin: dd/mm/aaaa o ISO; filtro_num_orden omite el periodo.
     * Requiere permiso de lectura OCC y conserva el alcance por vendedor.
     * Responde un array JSON; fechas inválidas producen HTTP 422 con respuesta/mensaje.
     *
     * @return json
     */
    public function getOrdenesClienteDatatable()
    {
        try {

            $arrData = array();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y limpia parámetros de filtro ]*/
            $fecha_ini        = strClean($_POST['fecha_ini']        ?? '');
            $fecha_fin        = strClean($_POST['fecha_fin']        ?? '');
            $filtro_num_orden = strClean($_POST['filtro_num_orden']   ?? '');
            $filtro_estatus   = strClean($_POST['filtro_estatus']   ?? '');
            $filtro_cliente   = strClean($_POST['filtro_cliente']   ?? '');

            // Unifica clientes nuevos y versiones anteriores sin alterar el contrato de éxito.
            try {
                [$fecha_ini, $fecha_fin] = $this->normalizarPeriodoOrdenesCliente($fecha_ini, $fecha_fin, $filtro_num_orden);
            } catch (\InvalidArgumentException $e) {
                http_response_code(422);
                header('Content-Type: application/json; charset=utf-8');
                die(json_encode(['respuesta' => 'error', 'mensaje' => $e->getMessage()], JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_vendedor = '';
            if ($rol_id === 4) {
                $ccveusuario_vendedor = strClean($this->session->get('ccveusuario') ?? '');
            }

            /*-------------------------------------------
            [ Obtiene el array de registros ]*/
            $class_model = new VentasModel;
            $arrData = $class_model->selectOrdenesClienteSeguimiento($fecha_ini, $fecha_fin, $filtro_estatus, $filtro_cliente, $ccveusuario_vendedor, $filtro_num_orden);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            $data_animation = "fadeIn";

            for ($i = 0; $i < count($arrData); $i++) {

                // Badge estatus
                $estatus_id = $arrData[$i]['estatus_proyecto_id'];
                $estatus_txt = $arrData[$i]['estatus_proyecto'];

                if ($estatus_id >= 11) {
                    $badge_class = 'bg-success';
                } elseif ($estatus_id >= 8) {
                    $badge_class = 'bg-primary';
                } elseif ($estatus_id >= 6) {
                    $badge_class = 'bg-info';
                } else {
                    $badge_class = 'bg-warning';
                }
                $arrData[$i]['estatus_badge'] = '<span class="badge ' . $badge_class . ' fs-11">' . htmlspecialchars($estatus_txt) . '</span>';

                // Monto formateado
                $moneda = $arrData[$i]['cmoneda'] ?? 'USD';
                $monto  = number_format((float)($arrData[$i]['monto_pedido'] ?? 0), 2, '.', ',');
                $arrData[$i]['monto_formateado'] = $moneda . ' $' . $monto;

                // Total seguimientos badge
                $total_seg = (int)($arrData[$i]['total_seguimientos'] ?? 0);
                if ($total_seg > 0) {
                    $arrData[$i]['seguimientos_badge'] = '<span class="badge bg-primary">' . $total_seg . '</span>';
                } else {
                    $arrData[$i]['seguimientos_badge'] = '<span class="badge bg-secondary">0</span>';
                }

                // Notas de último seguimiento (truncar si es muy largo)
                $nota = $arrData[$i]['ultimo_seguimiento_nota'] ?? '';
                if (strlen($nota) > 60) {
                    $arrData[$i]['ultimo_seguimiento_nota_corta'] = substr($nota, 0, 60) . '...';
                } else {
                    $arrData[$i]['ultimo_seguimiento_nota_corta'] = $nota;
                }

                // Botón Ver Detalle
                $venta_id_enc = openssl_encrypt($arrData[$i]['venta_id'], METHODENCRIPT, KEY);
                $pedido_id_enc = openssl_encrypt($arrData[$i]['pedido_id'], METHODENCRIPT, KEY);

                $btnDetalle = '<button type="button" class="btn btn-sm btn-outline-info oc-ver-detalle" '
                    . 'data-animation="' . $data_animation . '" '
                    . 'onclick="fntVerDetalle(this)" '
                    . 'data-venta-id="' . $venta_id_enc . '" '
                    . 'data-pedido-id="' . $pedido_id_enc . '" '
                    . 'title="Ver Detalle y Seguimiento">'
                    . '<i class="fa-regular fa-eye" aria-hidden="true"></i> Ver Detalle</button>';

                $btnDetalle = (!empty($this->permisosMod['r'])) ? $btnDetalle : '';
                $arrData[$i]['options'] = $btnDetalle;

                // Encriptar IDs para llamadas AJAX
                $arrData[$i]['venta_id_enc']  = $venta_id_enc;
                $arrData[$i]['pedido_id_enc'] = $pedido_id_enc;
                $arrData[$i]['venta_id']      = $venta_id_enc;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene el historial completo de seguimiento de una venta específica.
     *
     * @return json
     */
    // POST venta_id numérico/cifrado: lectura Proyecto/OCC y alcance de vendedor; denegación HTTP 403.
    public function getHistorialSeguimiento()
    {
        header('Content-Type: application/json; charset=utf-8');
        try {

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $permisoOrdenes  = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE]['r'] ?? 0;
            $permisoProyecto = $arrPermisos[MOD_SEGUIMIENTO_PROYECTO_VENTA]['r'] ?? 0;
            if (empty($permisoOrdenes) && empty($permisoProyecto)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y desencripta / obtiene venta_id ]*/
            $venta_id = $this->idProyectoSeguimiento($_POST['venta_id'] ?? '');

            if ($venta_id <= 0) {
                die(json_encode(getResponse('ID de proyecto no válido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Obtiene historial ]*/
            if (!$this->proyectoVisibleSeguimiento($venta_id, true)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            $class_model = new VentasModel;
            $arrData     = $class_model->selectHistorialSeguimientoVenta($venta_id, true);

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = $arrData;
        } catch (\Throwable $th) {
            http_response_code(500);
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Código Error: ' . self::prefijo_msj_error . '_1002. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * POST venta_id: adjuntos de seis orígenes, solo para un proyecto visible.
     * Lectura Proyecto/OCC con alcance de vendedor; conserva respuesta/data, HTTP 403 al denegar.
     *
     * @return json
     */
    public function getAdjuntosProyecto()
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $permisoProyecto = $arrPermisos[MOD_SEGUIMIENTO_PROYECTO_VENTA]['r'] ?? 0;
            $permisoOrdenes  = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE]['r'] ?? 0;
            if (empty($permisoProyecto) && empty($permisoOrdenes)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            $venta_id = $this->idProyectoSeguimiento($_POST['venta_id'] ?? '');

            if ($venta_id <= 0) {
                die(json_encode(getResponse('ID de proyecto no válido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            if (!$this->proyectoVisibleSeguimiento($venta_id, true)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            $arrData = $this->model->getAdjuntosProyectoVenta($venta_id);
            $arrData = array_values(array_filter($arrData, fn($adjunto) => !$this->adjuntoProveedorProyectoRestringido($adjunto)));

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = $arrData;
        } catch (\Throwable $th) {
            http_response_code(500);
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Código Error: ' . self::prefijo_msj_error . '_1003. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }

        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene los eventos de fechas estimadas de entrega a clientes para el calendario.
     * Usa la clasificación compartida con Estatus Cumplimiento de la lista de OCC.
     * Las partidas sin fecha siguen excluidas por selectFechasEntregaClientes.
     * POST filtro_num_orden opcional tiene prioridad sobre fecha_ini/fecha_fin.
     * Fechas dd/mm/aaaa o ISO; conserva permiso OCC y alcance por vendedor.
     * Fechas inválidas producen HTTP 422 con respuesta/mensaje.
     *
     * @return json
     */
    public function getCalendarioEntregasData()
    {
        try {
            $arrResponse = array(
                'respuesta' => 'ok',
                'resumen'   => array('total' => 0, 'vencidos' => 0, 'proximos' => 0, 'en_tiempo' => 0),
                'eventos'   => array(),
                'raw_data'  => array()
            );

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe parámetros de fecha opcionales ]*/
            $fecha_ini = strClean($_POST['fecha_ini'] ?? '');
            $fecha_fin = strClean($_POST['fecha_fin'] ?? '');
            $filtro_num_orden = trim(strClean($_POST['filtro_num_orden'] ?? ''));

            // Unifica clientes nuevos y versiones anteriores sin alterar el contrato de éxito.
            try {
                [$fecha_ini, $fecha_fin] = $this->normalizarPeriodoOrdenesCliente($fecha_ini, $fecha_fin, $filtro_num_orden);
            } catch (\InvalidArgumentException $e) {
                http_response_code(422);
                header('Content-Type: application/json; charset=utf-8');
                die(json_encode(['respuesta' => 'error', 'mensaje' => $e->getMessage()], JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_vendedor = '';
            if ($rol_id === 4) {
                $ccveusuario_vendedor = strClean($this->session->get('ccveusuario') ?? '');
            }

            /*-------------------------------------------
            [ Consulta el Modelo ]*/
            $class_model = new VentasModel;
            $arrData = $class_model->selectFechasEntregaClientes($fecha_ini, $fecha_fin, $ccveusuario_vendedor, $filtro_num_orden);

            $hoy = date('Y-m-d');


            $eventos = array();
            $raw_data = array();
            $count_entregados = 0;
            $count_vencidos   = 0;
            $count_proximos   = 0;
            $count_en_tiempo  = 0;
            $count_cancelados = 0;



            foreach ($arrData as $item) {
                $fecha_estimada = $item['fecha_estimada_entrega'];
                // Clasificación única compartida con el resumen de la lista de OCC.
                $cumplimiento = VentasModel::clasificarCumplimientoEntregaCliente($item, $hoy);
                foreach (['dias_restantes', 'tiempo_restante_str', 'estatus_codigo', 'estatus_label', 'badge_class'] as $campo) {
                    $item[$campo] = $cumplimiento[$campo];
                }
                $event_color = $cumplimiento['event_color'];
                $event_text_color = $cumplimiento['event_text_color'];
                switch ($cumplimiento['estatus_codigo']) {
                    case 'entregado': $count_entregados++; break;
                    case 'cancelado': $count_cancelados++; break;
                    case 'vencido': $count_vencidos++; break;
                    case 'proximo': $count_proximos++; break;
                    case 'en_tiempo': $count_en_tiempo++; break;
                }
                $oc_str = !empty($item['num_orden_compra']) ? $item['num_orden_compra'] : ('Pedido #' . $item['pedido_id']);
                $partida_str = !empty($item['codigo_partida']) ? $item['codigo_partida'] : '';
                
                $desc_limpia = trim(preg_replace('/\s+/', ' ', $item['descripcion'] ?? ''));
                if (mb_strlen($desc_limpia) > 60) {
                    $desc_corta = mb_substr($desc_limpia, 0, 60) . '...';
                } else {
                    $desc_corta = $desc_limpia;
                }

                $title_parts = array_filter([$oc_str, $partida_str, $desc_corta]);
                $event_title = implode(' - ', $title_parts);

                $eventos[] = array(
                    'id'              => $item['detalle_id'],
                    'title'           => $event_title,
                    'start'           => $fecha_estimada,
                    'backgroundColor' => $event_color,
                    'borderColor'     => $event_color,
                    'textColor'       => $event_text_color,
                    'extendedProps'   => $item
                );

                $raw_data[] = $item;
            }

            $arrResponse['resumen'] = array(
                'total'      => count($arrData),
                'entregados' => $count_entregados,
                'vencidos'   => $count_vencidos,
                'proximos'   => $count_proximos,
                'en_tiempo'  => $count_en_tiempo,
                'cancelados' => $count_cancelados
            );
            $arrResponse['eventos']  = $eventos;
            $arrResponse['raw_data'] = $raw_data;

        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * POST: busca proyectos visibles por id/folio y devuelve cabecera, checklist y partidas.
     * El checklist distingue cancelación histórica y las partidas identifican documento/moneda.
     * Los fallos de consulta responden HTTP 500 y status=false, sin sustituir etapas.
     * URL / AJAX: /seguimiento/buscarProyectoVenta
     * 
     * @return json
     */
    public function buscarProyectoVenta()
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $arrResponse = array(
                'status'    => false,
                'msg'       => '',
                'data'      => array(),
                'proyectos' => array(),
                'checklist' => array(),
                'partidas'  => array()
            );

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $arrResponse['msg'] = 'Acceso restringido';
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PROYECTO_VENTA] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                $arrResponse['msg'] = 'Acceso restringido';
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Parámetros de entrada ]*/
            $proyecto_id_input = strClean($_POST['proyecto_id'] ?? '');
            $venta_id_select   = intval($_POST['venta_id'] ?? 0);

            if (empty($proyecto_id_input) && $venta_id_select <= 0) {
                $arrResponse['msg'] = 'Debe ingresar la clave o número de folio del proyecto de venta.';
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $ccveusuario_vendedor = $this->vendedorProyectoSeguimiento();
            if ($ccveusuario_vendedor === null) {
                http_response_code(403);
                die(json_encode(['status' => false, 'msg' => 'Acceso restringido'], JSON_UNESCAPED_UNICODE));
            }

            $model = new SeguimientoModel();

            // El resumen solicita los mismos folios de documentos que el listado.
            // Si se especificó un venta_id directamente
            if ($venta_id_select > 0) {
                $proyectoData = $model->getProyectoVentaById($venta_id_select, $ccveusuario_vendedor, true);
                if (!empty($proyectoData)) {
                    $checklist    = $model->getChecklistProceso($proyectoData['id'], $proyectoData['estatus_proyecto_id']);
                    $partidasData = $model->getPartidasProyecto($proyectoData['id']);
                    $arrResponse['status']    = true;
                    $arrResponse['data']      = $proyectoData;
                    $arrResponse['checklist'] = $this->protegerChecklistProyectoVendedor($checklist);
                    $arrResponse['partidas']  = $this->protegerPartidasProyectoVendedor($partidasData);
                    $arrResponse['msg']       = 'Proyecto localizado correctamente';
                } else {
                    $arrResponse['msg'] = 'No se encontró el proyecto seleccionado.';
                }
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            // Buscar proyectos coincidentes
            $listaProyectos = $model->buscarProyectosVenta($proyecto_id_input, $ccveusuario_vendedor);

            if (empty($listaProyectos)) {
                $arrResponse['msg'] = 'No se encontraron proyectos de venta con la clave ingresada: "' . htmlspecialchars($proyecto_id_input) . '"';
            } elseif (count($listaProyectos) === 1) {
                // Exactamente 1 coincidencia
                $proyectoData = $model->getProyectoVentaById($listaProyectos[0]['id'], $ccveusuario_vendedor, true);
                $checklist    = $model->getChecklistProceso($proyectoData['id'], $proyectoData['estatus_proyecto_id']);
                $partidasData = $model->getPartidasProyecto($proyectoData['id']);
                $arrResponse['status']    = true;
                $arrResponse['data']      = $proyectoData;
                $arrResponse['proyectos'] = $listaProyectos;
                $arrResponse['checklist'] = $this->protegerChecklistProyectoVendedor($checklist);
                $arrResponse['partidas']  = $this->protegerPartidasProyectoVendedor($partidasData);
                $arrResponse['msg']       = 'Proyecto localizado correctamente';
            } else {
                // Múltiples coincidencias -> Devolver lista para que el usuario elija y cargar por defecto el primero
                $proyectoData = $model->getProyectoVentaById($listaProyectos[0]['id'], $ccveusuario_vendedor, true);
                $checklist    = $model->getChecklistProceso($proyectoData['id'], $proyectoData['estatus_proyecto_id']);
                $partidasData = $model->getPartidasProyecto($proyectoData['id']);
                $arrResponse['status']    = true;
                $arrResponse['data']      = $proyectoData;
                $arrResponse['proyectos'] = $listaProyectos;
                $arrResponse['checklist'] = $this->protegerChecklistProyectoVendedor($checklist);
                $arrResponse['partidas']  = $this->protegerPartidasProyectoVendedor($partidasData);
                $arrResponse['msg']       = 'Se encontraron ' . count($listaProyectos) . ' proyectos coincidentes.';
            }

        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            http_response_code(500);
            $arrResponse['status'] = false;
            $arrResponse['msg'] = 'No fue posible consultar el proyecto. Intenta nuevamente.';
        }

        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * POST venta_id: partidas de un proyecto visible, con permiso de lectura de Proyecto.
     * Conserva status/data; responde HTTP 403 sin permiso, vendedor o propiedad.
     * URL / AJAX: /seguimiento/getPartidasProyecto
     */
    public function getPartidasProyecto()
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $arrResponse = array('status' => false, 'data' => array());
            $venta_id = $this->idProyectoSeguimiento($_POST['venta_id'] ?? '');
            if (!$this->proyectoVisibleSeguimiento($venta_id)) {
                http_response_code(403);
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            if ($venta_id > 0) {
                $model = new SeguimientoModel();
                $arrData = $model->getPartidasProyecto($venta_id);
                $arrData = $this->protegerPartidasProyectoVendedor($arrData);
                $arrResponse['status'] = true;
                $arrResponse['data']   = $arrData;
            }
            die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
        } catch (\Throwable $th) {
            http_response_code(500);
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(array('status' => false, 'data' => array()), JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * POST: lista de proyectos con permiso de lectura y alcance de vendedor.
     * fecha_ini/fecha_fin admiten dd/mm/aaaa o ISO y extremos abiertos.
     * Éxito: array JSON (incluido []); errores: HTTP 403/422/500 con respuesta/mensaje.
     * URL / AJAX: /seguimiento/getProyectosVentaDatatable
     * 
     * @return json
     */
    public function getProyectosVentaDatatable()
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            $arrData = array();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PROYECTO_VENTA] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];
            if (empty($this->permisosMod['r'])) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y limpia parámetros de filtro ]*/
            foreach (['fecha_ini', 'fecha_fin'] as $campoFecha) {
                if (isset($_POST[$campoFecha]) && !is_string($_POST[$campoFecha])) {
                    http_response_code(422);
                    die(json_encode(getResponse('Ingresa fechas válidas en formato dd/mm/aaaa.', 'error'), JSON_UNESCAPED_UNICODE));
                }
            }
            $fecha_ini = strClean($_POST['fecha_ini'] ?? '');
            $fecha_fin = strClean($_POST['fecha_fin'] ?? '');
            $busqueda  = strClean($_POST['busqueda']  ?? '');
            $titulo    = strClean($_POST['titulo']    ?? '');
            $cliente   = strClean($_POST['cliente']   ?? '');
            $vendedor  = strClean($_POST['vendedor']  ?? '');

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $ccveusuario_vendedor = $this->vendedorProyectoSeguimiento();
            if ($ccveusuario_vendedor === null) {
                http_response_code(403);
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            // Mismo normalizador que OCC, admitiendo aquí periodos abiertos.
            try {
                [$fecha_ini, $fecha_fin] = $this->normalizarPeriodoOrdenesCliente($fecha_ini, $fecha_fin, '', true);
            } catch (\InvalidArgumentException $error) {
                http_response_code(422);
                die(json_encode(getResponse($error->getMessage(), 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Obtiene el array de registros ]*/
            $model = new SeguimientoModel();
            $arrData = $model->selectProyectosVentaSeguimiento($fecha_ini, $fecha_fin, $busqueda, $titulo, $cliente, $vendedor, $ccveusuario_vendedor);

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            for ($i = 0; $i < count($arrData); $i++) {
                $venta_id = $arrData[$i]['id'];
                $estatus_id = (int)$arrData[$i]['estatus_proyecto_id'];
                $estatus_txt = $arrData[$i]['estatus_proyecto'];

                if ($estatus_id === 2) {
                    $badge_class = 'bg-danger';
                } elseif ($estatus_id >= 7) {
                    $badge_class = 'bg-success';
                } elseif ($estatus_id >= 5) {
                    $badge_class = 'bg-info text-dark';
                } else {
                    $badge_class = 'bg-warning text-dark';
                }
                $arrData[$i]['estatus_badge'] = '<span class="badge ' . $badge_class . ' fs-11">' . htmlspecialchars($estatus_txt) . '</span>';

                $moneda = !empty($arrData[$i]['cmoneda']) ? $arrData[$i]['cmoneda'] : 'Sin moneda';
                $monto  = (float)($arrData[$i]['total'] ?? 0);
                $arrData[$i]['monto_formateado'] = $moneda . ' $' . number_format($monto, 2, '.', ',');

                $btnDetalle = '<button type="button" class="btn btn-sm btn-primary px-2 py-1 btnVerDetalleProyecto" data-id="' . $venta_id . '" title="Ver Detalle de Seguimiento"><i class="fa-regular fa-eye me-1"></i>Ver Detalle</button>';
                $arrData[$i]['options'] = $btnDetalle;
            }

            echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
            die();
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            http_response_code(500);
            echo json_encode(getResponse('No fue posible consultar los proyectos.', 'error'), JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    /**
     * Retira importes de una respuesta de órdenes a proveedor para el rol vendedor.
     * Conserva los totales de conteo de partidas, adjuntos y seguimientos.
     *
     * @param array $registro Fila del listado, calendario, encabezado o partida.
     * @return array Fila sin valores monetarios estructurados.
     */
    private function ocultarMontosProveedorVendedor(array $registro): array
    {
        foreach ($registro as $campo => $valor) {
            if (preg_match('/^total_(?:partidas|adjuntos|seguimientos)(?:_|$)/i', (string)$campo)) {
                continue;
            }
            if (preg_match('/(?:^|_)(?:precio|importe|subtotal|iva|impuesto|monto|total|descuento|costo|tipo_cambio)(?:_|$)/i', (string)$campo)) {
                $registro[$campo] = null;
            }
        }
        return $registro;
    }

    /**
     * Carga la Vista Ordenes de Compra Proveedores.
     * URL: /seguimiento/ordenesProveedor
     */
    public function ordenesProveedor()
    {
        try {
            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_PROVEEDOR] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];

            // Valida si tiene acceso a la pagina.
            if (empty($this->permisosMod['r'])) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_SEGUIMIENTO_ORDENES_PROVEEDOR);

            // Asigna los permisos de Módulo y SideBar
            $data['permisos']    = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            // Datos de Usuario en Sesión.
            $data['empresa_id']             = $this->session->get('empresa_id');
            $data['sucursal_id']            = $this->session->get('sucursal_id');
            $data['theme']                  = $this->session->get('theme');
            $data['usuario']['nombre_solo'] = $this->session->get('nombre_solo');
            $data['usuario']['email']       = $this->session->get('email');
            $data['usuario']['rol']         = $this->session->get('rol');
            $data['usuario']['rol_id']      = $this->session->get('rol_id');
            $data['usuario']['ccveusuario']  = $this->session->get('ccveusuario');

            // Configuracion
            $configuracion_model = new ConfiguracionModel;
            $configuracion_model->setEmpresaId($data['empresa_id']);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            // Id de Menu para script de Permisos de Boton exportar a Excel
            $data['menu'] = MOD_SEGUIMIENTO_ORDENES_PROVEEDOR;

            // Header
            $data['page_title']        = !empty($menu['name'])        ? $menu['name']        : 'Seguimiento Órdenes Proveedor';
            $data['meta_description']  = !empty($menu['descripcion']) ? $menu['descripcion'] : 'Seguimiento de órdenes de compra a proveedores';
            $data['meta_keywords']     = !empty($menu['tags'])        ? $menu['tags']        : 'seguimiento, ordenes, proveedores, compras, pedidos';

            // Form Principal
            $data['icon_form_title']  = !empty($menu['icon_form_title']) ? $menu['icon_form_title'] : '<i class="fa-regular fa-truck-ramp-box fa-fw text-primary"></i>';
            $data['page_form_title']  = $data['icon_form_title'] . (!empty($menu['form_title']) ? (' ' . $menu['form_title']) : ' Órdenes de Compra Proveedores');

            // Breadcrumb
            $data['page_breadcrumb']       = 'Seguimiento / Órdenes de Compra Proveedores';
            $data['page_card_title']       = !empty($menu['card_title']) ? $menu['card_title'] : 'Órdenes de Compra Proveedores';
            $data['page_card_description'] = $data['meta_description'];

            // JS Principal
            $data['page_functions_js'] = !empty($menu['js']) ? $menu['js'] : 'ordenes_proveedor.js';

            // Call Vista
            $this->views->getView($this, 'ordenes_proveedor', $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Obtiene la lista de órdenes a proveedores para llenar el DataTable.
     * El rol vendedor recibe el monto visible como «- - -» y sin importes crudos.
     * URL / AJAX: /seguimiento/getOrdenesProveedorDatatable
     *
     * @return json
     */
    public function getOrdenesProveedorDatatable()
    {
        try {
            $arrData = array();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_PROVEEDOR] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y limpia parámetros de filtro ]*/
            $fecha_ini            = strClean($_POST['fecha_ini']            ?? '');
            $fecha_fin            = strClean($_POST['fecha_fin']            ?? '');
            $filtro_num_orden     = strClean($_POST['filtro_num_orden']     ?? '');
            $filtro_estatus       = strClean($_POST['filtro_estatus']       ?? '');
            $filtro_proveedor     = strClean($_POST['filtro_proveedor']     ?? '');
            $filtro_estatus_orden = strClean($_POST['filtro_estatus_orden'] ?? '');

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_filtro = '';
            if ($rol_id === 4) {
                $ccveusuario_filtro = strClean($this->session->get('ccveusuario') ?? '');
            }

            if (!$this->session->getStatus() || (int)$this->session->get('rol_id') === 4 && $ccveusuario_filtro === '') {
                throw new \RuntimeException('Acceso restringido');
            }
            [$fecha_ini, $fecha_fin] = $this->normalizarPeriodoOrdenesCliente($fecha_ini, $fecha_fin, '');
            if (!in_array($filtro_estatus_orden, ['', '1', '2'], true) || mb_strlen($filtro_num_orden) > 200 || mb_strlen($filtro_proveedor) > 200) {
                throw new \InvalidArgumentException('Filtros no válidos');
            }

            /*-------------------------------------------
            [ Obtiene el array de registros ]*/
            $model = new SeguimientoModel();
            $arrData = $model->selectOrdenesProveedorSeguimiento(
                $fecha_ini,
                $fecha_fin,
                $filtro_estatus,
                $filtro_proveedor,
                $ccveusuario_filtro,
                $filtro_num_orden,
                $filtro_estatus_orden
            );

            /*-------------------------------------------
            [ Personaliza los datos del array ]*/
            $data_animation = "fadeIn";

            for ($i = 0; $i < count($arrData); $i++) {
                // Badge estatus de la orden a proveedor (tb_pedidos_proveedor.enviado)
                $enviado = intval($arrData[$i]['enviado'] ?? 0);
                if ($enviado === 1) {
                    $arrData[$i]['estatus_orden_badge'] = '<span class="badge bg-success fs-11"><i class="fa-regular fa-circle-check me-1"></i>Orden Activa</span>';
                    $arrData[$i]['estatus_orden_txt']   = 'Orden Activa';
                } elseif ($enviado === 2) {
                    $arrData[$i]['estatus_orden_badge'] = '<span class="badge bg-danger fs-11"><i class="fa-regular fa-ban me-1"></i>Orden Cancelada</span>';
                    $arrData[$i]['estatus_orden_txt']   = 'Orden Cancelada';
                } else {
                    $arrData[$i]['estatus_orden_badge'] = '<span class="badge bg-secondary fs-11">Borrador</span>';
                    $arrData[$i]['estatus_orden_txt']   = 'Borrador';
                }

                // Badge estatus de proyecto
                $estatus_id  = intval($arrData[$i]['estatus_proyecto_id']);
                $estatus_txt = $arrData[$i]['estatus_proyecto'];

                if ($estatus_id >= 11) {
                    $badge_class = 'bg-success';
                } elseif ($estatus_id >= 8) {
                    $badge_class = 'bg-primary';
                } elseif ($estatus_id >= 6) {
                    $badge_class = 'bg-info';
                } else {
                    $badge_class = 'bg-warning text-dark';
                }
                $arrData[$i]['estatus_badge']          = '<span class="badge ' . $badge_class . ' fs-11">' . htmlspecialchars($estatus_txt) . '</span>';
                $arrData[$i]['estatus_proyecto_badge'] = $arrData[$i]['estatus_badge'];

                // Monto formateado
                $moneda = $arrData[$i]['cmoneda'] ?? 'USD';
                $monto  = number_format((float)($arrData[$i]['monto_pedido'] ?? 0), 2, '.', ',');
                $arrData[$i]['monto_formateado'] = $moneda . ' $' . $monto;
                if ($rol_id === 4) {
                    $arrData[$i] = $this->ocultarMontosProveedorVendedor($arrData[$i]);
                    $arrData[$i]['monto_formateado'] = '- - -';
                    $arrData[$i]['montos_ocultos'] = true;
                }

                // Total seguimientos badge
                $total_seg = intval($arrData[$i]['total_seguimientos'] ?? 0);
                if ($total_seg > 0) {
                    $arrData[$i]['seguimientos_badge'] = '<span class="badge bg-primary">' . $total_seg . '</span>';
                } else {
                    $arrData[$i]['seguimientos_badge'] = '<span class="badge bg-secondary">0</span>';
                }

                // Total partidas badge con desglose de entregado
                $total_partidas            = intval($arrData[$i]['total_partidas'] ?? 0);
                $total_partidas_entregadas = intval($arrData[$i]['total_partidas_entregadas'] ?? 0);
                $total_partidas_canceladas = intval($arrData[$i]['total_partidas_canceladas'] ?? 0);
                $total_partidas_pendientes = intval($arrData[$i]['total_partidas_pendientes'] ?? 0);

                if ($total_partidas === 0) {
                    $arrData[$i]['partidas_badge'] = '<span class="badge bg-secondary">0</span>';
                } elseif ($total_partidas_entregadas === $total_partidas) {
                    $arrData[$i]['partidas_badge'] = '<span class="badge bg-primary" title="Todas las partidas entregadas (' . $total_partidas_entregadas . '/' . $total_partidas . ')"><i class="fa-regular fa-box-check me-1"></i>' . $total_partidas_entregadas . '/' . $total_partidas . '</span>';
                } elseif ($total_partidas_entregadas > 0) {
                    $arrData[$i]['partidas_badge'] = '<span class="badge bg-info text-dark" title="Partidas entregadas: ' . $total_partidas_entregadas . ' de ' . $total_partidas . '"><i class="fa-regular fa-boxes-stacked me-1"></i>' . $total_partidas_entregadas . '/' . $total_partidas . '</span>';
                } else {
                    $arrData[$i]['partidas_badge'] = '<span class="badge bg-secondary" title="' . $total_partidas . ' partidas pendientes"><i class="fa-regular fa-clock me-1"></i>' . $total_partidas . '</span>';
                }

                // Total adjuntos badge
                $total_adjuntos = intval($arrData[$i]['total_adjuntos'] ?? 0);
                $arrData[$i]['adjuntos_badge'] = '<span class="badge bg-secondary">' . $total_adjuntos . '</span>';

                // Notas de último seguimiento (truncar si es muy largo)
                $nota = $arrData[$i]['ultimo_seguimiento_nota'] ?? '';
                if (mb_strlen($nota) > 60) {
                    $arrData[$i]['ultimo_seguimiento_nota_corta'] = mb_substr($nota, 0, 60) . '...';
                } else {
                    $arrData[$i]['ultimo_seguimiento_nota_corta'] = $nota;
                }

                // Encriptar IDs para llamadas AJAX
                $pedido_id_enc = openssl_encrypt($arrData[$i]['pedido_id'], METHODENCRIPT, KEY);
                $venta_id_enc  = !empty($arrData[$i]['venta_id']) ? openssl_encrypt($arrData[$i]['venta_id'], METHODENCRIPT, KEY) : '';

                // Botón Ver Detalle
                $btnDetalle = '<button type="button" class="btn btn-sm btn-outline-info oc-ver-detalle" '
                    . 'data-animation="' . $data_animation . '" '
                    . 'onclick="fntVerDetalle(this)" '
                    . 'data-pedido-id="' . $pedido_id_enc . '" '
                    . 'data-venta-id="' . $venta_id_enc . '" '
                    . 'title="Ver Detalle y Seguimiento">'
                    . '<i class="fa-regular fa-eye" aria-hidden="true"></i> Ver Detalle</button>';

                $btnDetalle = (!empty($this->permisosMod['r'])) ? $btnDetalle : '';
                $arrData[$i]['options'] = $btnDetalle;

                $arrData[$i]['pedido_id_enc'] = $pedido_id_enc;
                $arrData[$i]['venta_id_enc']  = $venta_id_enc;
            }
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            http_response_code($th instanceof \InvalidArgumentException ? 400 : 403);
            die(json_encode(['status' => false, 'msg' => $th instanceof \InvalidArgumentException ? $th->getMessage() : 'No fue posible consultar las órdenes'], JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene los eventos de fechas estimadas de entrega de proveedores para el calendario.
     * URL / AJAX: /seguimiento/getCalendarioEntregasProveedorData
     *
     * @return json
     */
    public function getCalendarioEntregasProveedorData()
    {
        try {
            $arrResponse = array(
                'respuesta' => 'ok',
                'resumen'   => array('total' => 0, 'vencidos' => 0, 'proximos' => 0, 'en_tiempo' => 0),
                'eventos'   => array(),
                'raw_data'  => array()
            );

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_PROVEEDOR] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe parámetros de fecha opcionales ]*/
            $fecha_ini = strClean($_POST['fecha_ini'] ?? '');
            $fecha_fin = strClean($_POST['fecha_fin'] ?? '');
            $filtro_num_orden = strClean($_POST['filtro_num_orden'] ?? '');
            $filtro_proveedor = strClean($_POST['filtro_proveedor'] ?? '');
            $filtro_estatus_orden = strClean($_POST['filtro_estatus_orden'] ?? '');

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_filtro = '';
            if ($rol_id === 4) {
                $ccveusuario_filtro = strClean($this->session->get('ccveusuario') ?? '');
            }

            if (!$this->session->getStatus() || (int)$this->session->get('rol_id') === 4 && $ccveusuario_filtro === '') {
                throw new \RuntimeException('Acceso restringido');
            }
            [$fecha_ini, $fecha_fin] = $this->normalizarPeriodoOrdenesCliente($fecha_ini, $fecha_fin, '');
            if (!in_array($filtro_estatus_orden, ['', '1', '2'], true) || mb_strlen($filtro_num_orden) > 200 || mb_strlen($filtro_proveedor) > 200) {
                throw new \InvalidArgumentException('Filtros no válidos');
            }

            /*-------------------------------------------
            [ Consulta el Modelo ]*/
            $model = new SeguimientoModel();
            $arrData = $model->selectFechasEntregaProveedores($fecha_ini, $fecha_fin, $ccveusuario_filtro, $filtro_num_orden, $filtro_proveedor, $filtro_estatus_orden);

            $hoy = date('Y-m-d');
            $limite_proximo = date('Y-m-d', strtotime('+7 days'));

            $eventos = array();
            $raw_data = array();
            $count_entregados = 0;
            $count_vencidos   = 0;
            $count_proximos   = 0;
            $count_en_tiempo  = 0;
            $count_cancelados = 0;

            $hoy_dt = new DateTime($hoy);

            foreach ($arrData as $item) {
                $fecha_estimada = $item['fecha_estimada_entrega'];
                $fecha_est_dt   = new DateTime($fecha_estimada);
                $diff           = $hoy_dt->diff($fecha_est_dt);
                $dias_restantes = (int)$diff->format('%r%a');

                $entregado_val  = intval($item['entregado'] ?? 0);

                // Cálculo de retraso real respecto a la fecha de entrega en almacén (tb_recibos.fchRecibo)
                $dias_retraso_entrega = 0;
                if (!empty($item['fecha_recibo']) && $item['fecha_recibo'] != '0000-00-00' && $item['fecha_recibo'] != '0000-00-00 00:00:00') {
                    $fecha_recibo_str = substr($item['fecha_recibo'], 0, 10);
                    $fecha_recibo_dt  = new DateTime($fecha_recibo_str);
                    $diff_recibo      = $fecha_est_dt->diff($fecha_recibo_dt);
                    $dias_diff_recibo = (int)$diff_recibo->format('%r%a'); // > 0 indica que fchRecibo es posterior a fecha_estimada

                    if ($dias_diff_recibo > 0) {
                        $dias_retraso_entrega = $dias_diff_recibo;
                    }
                }

                if ((int)($item['pedido_enviado'] ?? 1) === 2 || $entregado_val === 2) {
                    $estatus_codigo = 'cancelado';
                    $estatus_label = 'Orden/entrega cancelada';
                    $badge_class = 'bg-secondary';
                    $event_color = '#6c757d';
                    $event_text_color = '#ffffff';
                    $tiempo_restante_str = 'Cancelada';
                    $count_cancelados++;
                } elseif ($entregado_val === 1) {
                    // 1 = Entregado
                    $estatus_codigo      = 'entregado';
                    $estatus_label       = 'Entregado';
                    $badge_class         = 'bg-primary';
                    $event_color         = '#0d6efd';
                    $event_text_color    = '#ffffff';

                    if ($dias_retraso_entrega > 0) {
                        $tiempo_restante_str = 'Entregado con ' . $dias_retraso_entrega . ' día' . ($dias_retraso_entrega > 1 ? 's' : '') . ' de retraso';
                    } elseif (!empty($item['fecha_recibo']) && $item['fecha_recibo'] != '0000-00-00') {
                        $tiempo_restante_str = 'Entregado a tiempo en almacén';
                    } else {
                        $tiempo_restante_str = 'Entregado por proveedor';
                    }
                    $count_entregados++;
                } elseif ($entregado_val === 2) {
                    // 2 = Entrega Cancelada
                    $estatus_codigo      = 'cancelado';
                    $estatus_label       = 'Entrega Cancelada';
                    $badge_class         = 'bg-secondary';
                    $event_color         = '#6c757d';
                    $event_text_color    = '#ffffff';
                    $tiempo_restante_str = 'Entrega cancelada';
                    $count_cancelados++;
                } else {
                    // 0 = Pendiente de Entrega
                    if ($dias_retraso_entrega > 0) {
                        $tiempo_restante_str = 'Entregado con ' . $dias_retraso_entrega . ' día' . ($dias_retraso_entrega > 1 ? 's' : '') . ' de retraso';
                    } else {
                        if ($dias_restantes > 0) {
                            $tiempo_restante_str = $dias_restantes . ' día' . ($dias_restantes > 1 ? 's' : '');
                        } elseif ($dias_restantes === 0) {
                            $tiempo_restante_str = '0 días (Entrega hoy)';
                        } else {
                            $tiempo_restante_str = abs($dias_restantes) . ' día' . (abs($dias_restantes) > 1 ? 's' : '') . ' de atraso';
                        }
                    }

                    if ($fecha_estimada < $hoy) {
                        $estatus_codigo   = 'vencido';
                        $estatus_label    = 'Vencido (Pendiente)';
                        $badge_class      = 'bg-danger';
                        $event_color      = '#dc3545';
                        $event_text_color = '#ffffff';
                        $count_vencidos++;
                    } elseif ($fecha_estimada <= $limite_proximo) {
                        $estatus_codigo   = 'proximo';
                        $estatus_label    = 'Próximo a Vencer (<= 7 días)';
                        $badge_class      = 'bg-warning text-dark';
                        $event_color      = '#ffc107';
                        $event_text_color = '#212529';
                        $count_proximos++;
                    } else {
                        $estatus_codigo   = 'en_tiempo';
                        $estatus_label    = 'En Tiempo';
                        $badge_class      = 'bg-success';
                        $event_color      = '#198754';
                        $event_text_color = '#ffffff';
                        $count_en_tiempo++;
                    }
                }

                $item['dias_retraso_entrega'] = $dias_retraso_entrega;
                $item['dias_restantes']      = $dias_restantes;
                $item['tiempo_restante_str'] = $tiempo_restante_str;
                $item['estatus_codigo']      = $estatus_codigo;
                $item['estatus_label']       = $estatus_label;
                $item['badge_class']         = $badge_class;
                if ($rol_id === 4) {
                    // extendedProps y raw_data comparten este registro ya redactado.
                    $item = $this->ocultarMontosProveedorVendedor($item);
                }

                $oc_str      = !empty($item['num_orden_compra']) ? $item['num_orden_compra'] : ('Pedido Prov. #' . $item['pedido_id']);
                $prov_str    = !empty($item['proveedor']) ? $item['proveedor'] : '';
                $partida_str = !empty($item['codigo_partida']) ? $item['codigo_partida'] : '';

                $desc_limpia = trim(preg_replace('/\s+/', ' ', $item['descripcion'] ?? ''));
                if (mb_strlen($desc_limpia) > 50) {
                    $desc_corta = mb_substr($desc_limpia, 0, 50) . '...';
                } else {
                    $desc_corta = $desc_limpia;
                }

                $title_parts = array_filter([$oc_str, $prov_str, $partida_str, $desc_corta]);
                $event_title = implode(' - ', $title_parts);

                $eventos[] = array(
                    'id'              => $item['detalle_id'],
                    'title'           => $event_title,
                    'start'           => $fecha_estimada,
                    'backgroundColor' => $event_color,
                    'borderColor'     => $event_color,
                    'textColor'       => $event_text_color,
                    'extendedProps'   => $item
                );

                $raw_data[] = $item;
            }

            $arrResponse['resumen'] = array(
                'total'      => count($arrData),
                'entregados' => $count_entregados,
                'vencidos'   => $count_vencidos,
                'proximos'   => $count_proximos,
                'en_tiempo'  => $count_en_tiempo,
                'cancelados' => $count_cancelados
            );
            $arrResponse['eventos']  = $eventos;
            $arrResponse['raw_data'] = $raw_data;
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            http_response_code($th instanceof \InvalidArgumentException ? 400 : 403);
            die(json_encode(['respuesta' => 'error', 'msg' => $th instanceof \InvalidArgumentException ? $th->getMessage() : 'No fue posible consultar el calendario'], JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Obtiene los datos detallados de una orden de compra a proveedor,
     * incluyendo datos generales, partidas (tb_pedidos_proveedor_detalle),
     * adjuntos (tb_pedidos_proveedor_adjuntos) y la bitácora de seguimiento.
     * Para rol vendedor, elimina importes estructurados antes de emitir JSON.
     * URL / AJAX: /seguimiento/getDetallePedidoProveedor
     *
     * @return json
     */
    public function getDetallePedidoProveedor()
    {
        try {
            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_PROVEEDOR] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y desencripta pedido_id ]*/
            $pedido_id_input = strClean($_POST['pedido_id'] ?? '');
            if (empty($pedido_id_input)) {
                die(json_encode(getResponse('Debe especificar el ID de la orden a proveedor', 'error'), JSON_UNESCAPED_UNICODE));
            }

            if (is_numeric($pedido_id_input)) {
                $pedido_id = intval($pedido_id_input);
            } else {
                $pedido_id = intval(openssl_decrypt($pedido_id_input, METHODENCRIPT, KEY));
            }

            if ($pedido_id <= 0) {
                die(json_encode(getResponse('ID de orden a proveedor no válido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Consultas a través del Modelo ]*/
            $model = new SeguimientoModel();
            $rol_id = (int)($this->session->get('rol_id') ?? 0);
            $ccveusuario_filtro = $rol_id === 4 ? strClean($this->session->get('ccveusuario') ?? '') : '';
            if (!$this->session->getStatus() || ($rol_id === 4 && $ccveusuario_filtro === '')) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $detallePedido = $model->selectDetallePedidoProveedorCompleto($pedido_id, $ccveusuario_filtro);
            if (empty($detallePedido)) {
                die(json_encode(getResponse('No se encontró la orden de compra a proveedor especificada.', 'error'), JSON_UNESCAPED_UNICODE));
            }

            $partidas = $model->selectPartidasPedidoProveedor($pedido_id);
            if ($rol_id === 4) {
                $detallePedido = $this->ocultarMontosProveedorVendedor($detallePedido);
                $partidas = array_map([$this, 'ocultarMontosProveedorVendedor'], $partidas);
            }
            $adjuntos = $model->selectAdjuntosPedidoProveedor($pedido_id);

            // Obtener venta_id para consultar la bitácora de seguimientos
            $venta_id = intval($detallePedido['venta_id'] ?? 0);
            $historial = [];
            if ($venta_id > 0) {
                $ventasModel = new VentasModel();
                $historial = $ventasModel->selectHistorialSeguimientoVenta($venta_id);
            }

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = array(
                'pedido'         => $detallePedido,
                'partidas'       => $partidas,
                'adjuntos'       => $adjuntos,
                'historial'      => $historial,
                'montos_ocultos' => $rol_id === 4
            );
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Código Error: ' . self::prefijo_msj_error . '_2001. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /** Sirve un adjunto solo si pertenece a una orden visible para el usuario. */
    public function getArchivoProveedor()
    {
        $permisos = getPermisosGlobal();
        if (!$this->session->getStatus() || empty($permisos[MOD_SEGUIMIENTO_ORDENES_PROVEEDOR]['r'])) {
            http_response_code(403);
            exit;
        }
        $pedido_input = $_GET['pedido_id'] ?? '';
        $archivo = $_GET['archivo'] ?? '';
        if (!is_string($pedido_input) || !is_string($archivo) || $archivo === '' || basename($archivo) !== $archivo) {
            http_response_code(400);
            exit;
        }
        $pedido_id = ctype_digit($pedido_input) ? (int)$pedido_input : (int)openssl_decrypt($pedido_input, METHODENCRIPT, KEY);
        $rol_id = (int)($this->session->get('rol_id') ?? 0);
        $usuario = $rol_id === 4 ? (string)($this->session->get('ccveusuario') ?? '') : '';
        if ($pedido_id <= 0 || ($rol_id === 4 && $usuario === '')) {
            http_response_code(403);
            exit;
        }
        $model = new SeguimientoModel();
        $pedido = $model->selectDetallePedidoProveedorCompleto($pedido_id, $usuario);
        if (!$pedido) {
            http_response_code(404);
            exit;
        }
        $permitido = false;
        foreach ($model->selectAdjuntosPedidoProveedor($pedido_id) as $adjunto) {
            if (($adjunto['archivo'] ?? '') === $archivo) $permitido = true;
        }
        $venta_id = (int)($pedido['venta_id'] ?? 0);
        if (!$permitido && $venta_id > 0) {
            foreach ((new VentasModel())->selectHistorialSeguimientoVenta($venta_id) as $seguimiento) {
                if (($seguimiento['archivo'] ?? '') === $archivo) $permitido = true;
            }
        }
        $directorio = realpath(dirname(__DIR__) . '/Assets/files/ventas');
        $ruta = $directorio ? realpath($directorio . DIRECTORY_SEPARATOR . $archivo) : false;
        if (!$permitido || !$ruta || dirname($ruta) !== $directorio || !is_file($ruta)) {
            http_response_code(404);
            exit;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($ruta) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        $disposicion = in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/gif', 'image/webp'], true) ? 'inline' : 'attachment';
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: ' . $disposicion . '; filename="' . str_replace(['"', "\r", "\n"], '', $archivo) . '"');
        header('Content-Length: ' . filesize($ruta));
        readfile($ruta);
        exit;
    }

    /**
     * Obtiene el detalle completo de una orden de compra de cliente:
     * partidas (tb_pedidos_cliente_detalle), adjuntos (tb_pedidos_cliente_adjuntos)
     * e historial de seguimiento (tb_ventas_seguimiento).
     * Cada partida añade cumplimiento_entrega con la regla compartida del calendario (30 días).
     * Rechaza pedidos no finalizados (enviado distinto de 1) antes de consultar sus datos o historial.
     * URL / AJAX: /seguimiento/getDetallePedidoCliente
     *
     * @return json
     */
    public function getDetallePedidoCliente()
    {
        try {
            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_ORDENES_CLIENTE] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y desencripta pedido_id y venta_id ]*/
            $pedido_id_input = strClean($_POST['pedido_id'] ?? '');
            $venta_id_input  = strClean($_POST['venta_id']  ?? '');

            $pedido_id = 0;
            if (!empty($pedido_id_input)) {
                if (is_numeric($pedido_id_input)) {
                    $pedido_id = intval($pedido_id_input);
                } else {
                    $pedido_id = intval(openssl_decrypt($pedido_id_input, METHODENCRIPT, KEY));
                }
            }

            $venta_id = 0;
            if (!empty($venta_id_input)) {
                if (is_numeric($venta_id_input)) {
                    $venta_id = intval($venta_id_input);
                } else {
                    $venta_id = intval(openssl_decrypt($venta_id_input, METHODENCRIPT, KEY));
                }
            }

            if ($pedido_id <= 0 && $venta_id <= 0) {
                die(json_encode(getResponse('Debe especificar el ID de la orden o venta.', 'error'), JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Consultas a través del Modelo ]*/
            $model = new SeguimientoModel();
            // La OCC debe estar finalizada; la venta real del encabezado gobierna todo el detalle.
            $pedidoFinalizado = $model->selectPedidoClienteFinalizado($pedido_id, $venta_id);
            if (empty($pedidoFinalizado)) {
                die(json_encode(getResponse('La orden de compra del cliente no está finalizada o no corresponde a la venta indicada.', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $pedido_id = (int)$pedidoFinalizado['id'];
            $venta_id = (int)$pedidoFinalizado['venta_id'];
            $partidas = $model->selectPartidasPedidoCliente($pedido_id, $venta_id);
            // Mismo cálculo y fecha de referencia que el calendario y el resumen por OCC.
            $hoy = date('Y-m-d');
            foreach ($partidas as &$partida) {
                $partida['cumplimiento_entrega'] = VentasModel::clasificarCumplimientoEntregaCliente($partida, $hoy);
            }
            unset($partida);
            $adjuntos = $model->selectAdjuntosPedidoCliente($pedido_id, $venta_id);

            // Obtener bitácora de seguimientos
            $historial = [];
            if ($venta_id > 0) {
                $ventasModel = new VentasModel();
                $historial = $ventasModel->selectHistorialSeguimientoVenta($venta_id);
            }

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = array(
                'partidas'  => $partidas,
                'adjuntos'  => $adjuntos,
                'historial' => $historial
            );
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Código Error: ' . self::prefijo_msj_error . '_2002. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }

        /*-------------------------------------------
        [ Retorna respuesta json_encode ]*/
        die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
    }

    /**
     * =========================================================================
     * MÓDULO: PARTIDAS PENDIENTES DE COTIZAR
     * =========================================================================
     */

    /**
     * Carga la Vista Partidas Pendiente de Cotizar.
     * URL: /seguimiento/partidasPendientesCotizar
     */
    public function partidasPendientesCotizar()
    {
        try {
            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                $this->session->redirect('inicio');
                return;
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PARTIDAS_COTIZAR] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];

            // Valida si tiene acceso a la pagina.
            if (empty($this->permisosMod['r'])) {
                echo "<h4>Lo sentimos, Acceso restringido</h4>";
                die();
            }

            /*-------------------------------------------
            [ Obtener datos de Modulo ]*/
            $menus_model = new MenusModel;
            $menu = $menus_model->selectMenu(MOD_SEGUIMIENTO_PARTIDAS_COTIZAR);

            // Asigna los permisos de Módulo y SideBar
            $data['permisos']    = $arrPermisos;
            $data['permisosMod'] = $this->permisosMod;

            // Datos de Usuario en Sesión.
            $data['empresa_id']             = $this->session->get('empresa_id');
            $data['sucursal_id']            = $this->session->get('sucursal_id');
            $data['theme']                  = $this->session->get('theme');
            $data['usuario']['nombre_solo'] = $this->session->get('nombre_solo');
            $data['usuario']['email']       = $this->session->get('email');
            $data['usuario']['rol']         = $this->session->get('rol');
            $data['usuario']['rol_id']      = $this->session->get('rol_id');
            $data['usuario']['ccveusuario']  = $this->session->get('ccveusuario');

            // Configuracion
            $configuracion_model = new ConfiguracionModel;
            $configuracion_model->setEmpresaId($data['empresa_id']);
            $configuracion = $configuracion_model->selectRecord($configuracion_model);
            $data['configuracion'] = $configuracion;

            // Id de Menu
            $data['menu'] = MOD_SEGUIMIENTO_PARTIDAS_COTIZAR;

            // Header
            $data['page_title']        = !empty($menu['name'])        ? $menu['name']        : 'Partidas Pendiente de Cotizar';
            $data['meta_description']  = !empty($menu['descripcion']) ? $menu['descripcion'] : 'Seguimiento de partidas pendientes de cotizar por proveedor y proyecto de venta';
            $data['meta_keywords']     = !empty($menu['tags'])        ? $menu['tags']        : 'seguimiento, partidas, pendientes, cotizar, proveedores, cotizaciones';

            // Form Principal
            $data['icon_form_title']  = !empty($menu['icon_form_title']) ? $menu['icon_form_title'] : '<i class="fa-regular fa-clipboard-question fa-fw text-primary"></i>';
            $data['page_form_title']  = $data['icon_form_title'] . (!empty($menu['form_title']) ? (' ' . $menu['form_title']) : ' Partidas Pendiente de Cotizar');

            // Breadcrumb
            $data['page_breadcrumb']       = 'Seguimiento / Partidas Pendiente de Cotizar';
            $data['page_card_title']       = !empty($menu['card_title']) ? $menu['card_title'] : 'Partidas Pendiente de Cotizar';
            $data['page_card_description'] = $data['meta_description'];

            // JS Principal
            $data['page_functions_js'] = !empty($menu['js']) ? $menu['js'] : 'partidas_pendientes_cotizar.js';

            // Call Vista
            $this->views->getView($this, 'partidas_pendientes_cotizar', $data);
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
        }
    }

    /**
     * Obtiene la lista de partidas pendientes de cotizar para el DataTable.
     * URL / AJAX: /seguimiento/getPartidasPendientesCotizarDatatable
     *
     * @return json
     */
    public function getPartidasPendientesCotizarDatatable()
    {
        try {
            $arrData = array();

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PARTIDAS_COTIZAR] ?? ['r' => 0, 'c' => 0, 'u' => 0, 'd' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrData, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Recibe y limpia parámetros de filtro ]*/
            $fecha_ini         = strClean($_POST['fecha_ini']         ?? '');
            $fecha_fin         = strClean($_POST['fecha_fin']         ?? '');
            $filtro_proveedor  = strClean($_POST['filtro_proveedor']  ?? '');
            $filtro_proyecto   = strClean($_POST['filtro_proyecto']   ?? '');
            $filtro_solicitud  = strClean($_POST['filtro_solicitud']  ?? '');
            $filtro_antiguedad = strClean($_POST['filtro_antiguedad'] ?? '');
            $filtro_busqueda   = strClean($_POST['filtro_busqueda']   ?? '');

            // Formateo de fechas si vienen en DD/MM/YYYY
            if (!empty($fecha_ini) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha_ini)) {
                $parts = explode('/', $fecha_ini);
                $fecha_ini = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }
            if (!empty($fecha_fin) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha_fin)) {
                $parts = explode('/', $fecha_fin);
                $fecha_fin = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }

            /*-------------------------------------------
            [ Filtro Vendedor (rol_id = 4) ]*/
            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_vendedor = '';
            if ($rol_id === 4) {
                $ccveusuario_vendedor = strClean($this->session->get('ccveusuario') ?? '');
            }

            /*-------------------------------------------
            [ Consulta el Modelo ]*/
            // Ya se valido el alcance. Estas consultas no escriben en la sesion.
            if (session_status() === PHP_SESSION_ACTIVE) { session_write_close(); }
            $model = $this->model;
            $arrData = $model->selectPartidasPendientesCotizar(
                $fecha_ini,
                $fecha_fin,
                $filtro_proveedor,
                $filtro_proyecto,
                $filtro_solicitud,
                $filtro_antiguedad,
                $ccveusuario_vendedor,
                $filtro_busqueda
            );

            /*-------------------------------------------
            [ Personaliza y formatea los datos del array ]*/
            $data_animation = "fadeIn";

            for ($i = 0; $i < count($arrData); $i++) {
                $dias = (int)($arrData[$i]['dias_transcurridos'] ?? 0);
                $horas = (int)($arrData[$i]['horas_transcurridas'] ?? 0);

                // 1. Semáforo / Badge de Tiempo Transcurrido
                if ($dias == 0) {
                    $badge_tiempo = '<span class="badge bg-success fs-11" title="Enviado hoy hace ' . $horas . ' horas"><i class="fa-regular fa-clock me-1"></i>Hoy (' . $horas . 'h)</span>';
                } elseif ($dias <= 2) {
                    $badge_tiempo = '<span class="badge bg-success fs-11" title="En tiempo: ' . $dias . ' días"><i class="fa-regular fa-circle-check me-1"></i>' . $dias . ' días</span>';
                } elseif ($dias <= 5) {
                    $badge_tiempo = '<span class="badge bg-warning text-dark fs-11" title="En espera: ' . $dias . ' días"><i class="fa-regular fa-hourglass-half me-1"></i>' . $dias . ' días</span>';
                } elseif ($dias <= 10) {
                    $badge_tiempo = '<span class="badge bg-danger fs-11" title="Demorado: ' . $dias . ' días"><i class="fa-solid fa-triangle-exclamation me-1"></i>' . $dias . ' días</span>';
                } else {
                    $badge_tiempo = '<span class="badge bg-dark text-danger border border-danger fs-11" title="Crítico: ' . $dias . ' días"><i class="fa-solid fa-fire me-1 text-danger"></i>' . $dias . ' días</span>';
                }
                $arrData[$i]['tiempo_transcurrido_badge'] = $badge_tiempo;

                // 2. Badge Estatus Cotización
                $arrData[$i]['estatus_cotizacion_badge'] = '<span class="badge bg-warning text-dark fs-11"><i class="fa-regular fa-clock me-1"></i>Pendiente</span>';

                // 3. Cantidad formateada
                $cant = number_format((float)($arrData[$i]['cantidad'] ?? 0), 2, '.', ',');
                $um = htmlspecialchars($arrData[$i]['unidad_medida'] ?? 'PZA');
                $arrData[$i]['cantidad_formateada'] = $cant . ' ' . $um;

                // 4. Botón Ver Detalle
                $cotizacion_id = intval($arrData[$i]['cotizacion_id']);
                $btnDetalle = '<button type="button" class="btn btn-sm btn-outline-info oc-ver-detalle" '
                    . 'data-animation="' . $data_animation . '" '
                    . 'onclick="fntVerDetalleSolicitud(' . $cotizacion_id . ')" '
                    . 'title="Ver Detalle de Solicitud">'
                    . '<i class="fa-regular fa-eye" aria-hidden="true"></i> Ver Detalle</button>';

                $btnDetalle = (!empty($this->permisosMod['r'])) ? $btnDetalle : '';
                $arrData[$i]['options'] = $btnDetalle;
            }

            echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
            die();
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            http_response_code(500);
            echo json_encode(array(), JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    /**
     * Obtiene los KPIs de resumen para las tarjetas superiores.
     * URL / AJAX: /seguimiento/getPartidasPendientesKPIs
     *
     * @return json
     */
    public function getPartidasPendientesKPIs()
    {
        try {
            $arrResponse = array(
                'respuesta' => 'error',
                'mensaje'   => 'Error al cargar KPIs',
                'data'      => array()
            );

            /*-------------------------------------------
            [ Validación de Permisos ]*/
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PARTIDAS_COTIZAR] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            /*-------------------------------------------
            [ Parámetros de Filtro ]*/
            $fecha_ini         = strClean($_POST['fecha_ini']         ?? '');
            $fecha_fin         = strClean($_POST['fecha_fin']         ?? '');
            $filtro_proveedor  = strClean($_POST['filtro_proveedor']  ?? '');
            $filtro_proyecto   = strClean($_POST['filtro_proyecto']   ?? '');
            $filtro_solicitud  = strClean($_POST['filtro_solicitud']  ?? '');
            $filtro_antiguedad = strClean($_POST['filtro_antiguedad'] ?? '');
            $filtro_busqueda   = strClean($_POST['filtro_busqueda']   ?? '');

            if (!empty($fecha_ini) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha_ini)) {
                $parts = explode('/', $fecha_ini);
                $fecha_ini = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }
            if (!empty($fecha_fin) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fecha_fin)) {
                $parts = explode('/', $fecha_fin);
                $fecha_fin = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            }

            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_vendedor = '';
            if ($rol_id === 4) {
                $ccveusuario_vendedor = strClean($this->session->get('ccveusuario') ?? '');
            }

            // Ya se valido el alcance. Estas consultas no escriben en la sesion.
            if (session_status() === PHP_SESSION_ACTIVE) { session_write_close(); }
            $model = $this->model;
            $kpis = $model->getKPIsPartidasPendientesCotizar(
                $fecha_ini,
                $fecha_fin,
                $filtro_proveedor,
                $filtro_proyecto,
                $filtro_solicitud,
                $filtro_antiguedad,
                $ccveusuario_vendedor,
                $filtro_busqueda
            );

            $arrResponse['respuesta'] = 'ok';
            $arrResponse['mensaje']   = 'KPIs obtenidos correctamente';
            $arrResponse['data']      = $kpis;

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
            die();
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            echo json_encode(getResponse('Error al calcular KPIs', 'error'), JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    /**
     * Obtiene los catálogos de Proveedores y Proyectos para alimentar los selects de filtro.
     * URL / AJAX: /seguimiento/getFiltrosPendientesCotizar
     *
     * @return json
     */
    public function getFiltrosPendientesCotizar()
    {
        try {
            $arrResponse = array(
                'respuesta'   => 'error',
                'proveedores' => array(),
                'proyectos'   => array()
            );

            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PARTIDAS_COTIZAR] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode($arrResponse, JSON_UNESCAPED_UNICODE));
            }

            $rol_id = intval($this->session->get('rol_id') ?? 0);
            $ccveusuario_vendedor = '';
            if ($rol_id === 4) {
                $ccveusuario_vendedor = strClean($this->session->get('ccveusuario') ?? '');
            }

            // Ya se valido el alcance. Estas consultas no escriben en la sesion.
            if (session_status() === PHP_SESSION_ACTIVE) { session_write_close(); }
            $model = $this->model;
            $proveedores = $model->getProveedoresConPendientesCotizar();
            $proyectos   = $model->getProyectosConPendientesCotizar($ccveusuario_vendedor);

            $arrResponse['respuesta']   = 'ok';
            $arrResponse['proveedores'] = $proveedores;
            $arrResponse['proyectos']   = $proyectos;

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
            die();
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
            die();
        }
    }

    /**
     * Obtiene el detalle de una solicitud de cotización para mostrar en modal.
     * URL / AJAX: /seguimiento/getDetalleSolicitudModal
     *
     * @return json
     */
    public function getDetalleSolicitudModal()
    {
        try {
            $arrPermisos = getPermisosGlobal();
            if (empty($arrPermisos)) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }
            $this->permisosMod = $arrPermisos[MOD_SEGUIMIENTO_PARTIDAS_COTIZAR] ?? ['r' => 0];
            if (empty($this->permisosMod['r'])) {
                die(json_encode(getResponse('Acceso restringido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            $cotizacion_id_input = strClean($_POST['cotizacion_id'] ?? '');
            if (empty($cotizacion_id_input)) {
                die(json_encode(getResponse('Debe seleccionar una solicitud de cotización', 'error'), JSON_UNESCAPED_UNICODE));
            }

            if (is_numeric($cotizacion_id_input)) {
                $cotizacion_id = intval($cotizacion_id_input);
            } else {
                $cotizacion_id = intval(openssl_decrypt($cotizacion_id_input, METHODENCRIPT, KEY));
            }

            if ($cotizacion_id <= 0) {
                die(json_encode(getResponse('ID de cotización no válido', 'error'), JSON_UNESCAPED_UNICODE));
            }

            // Ya se valido el alcance. Estas consultas no escriben en la sesion.
            if (session_status() === PHP_SESSION_ACTIVE) { session_write_close(); }
            $model = $this->model;
            $detalle = $model->getDetalleSolicitudCotizacionCompleta($cotizacion_id);

            if (empty($detalle['cabecera'])) {
                die(json_encode(getResponse('No se encontró la solicitud de cotización solicitada', 'error'), JSON_UNESCAPED_UNICODE));
            }

            $arrResponse = getResponse('Datos encontrados', 'ok', false);
            $arrResponse['data'] = $detalle;

            echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
            die();
        } catch (\Throwable $th) {
            getLoggerSystem()->error(getMensajeError($th));
            die(json_encode(getResponse('Código Error: ' . self::prefijo_msj_error . '_3001. Error Desconocido'), JSON_UNESCAPED_UNICODE));
        }
    }
}




