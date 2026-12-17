# UI/UX web — LFM Control
Aplicar [controlesforms.md](../../rules/controlesforms.md) y comparar con vistas reales del flujo comercial. Reutilizar Template, Assets/app y componentes cargados por el módulo.
Aplicar la [fuente de la vista (MS Reference Sans Serif en la nueva plantilla)](../../rules/controlesforms.md#tipografia-estandar) en todos los módulos actuales y nuevos. Reutilizar Template/font_family.php, font-family.css y sus variables; conservar las escalas de variables.css, typography.css y reports.css. Verificar datatable-style.css y select2-style.css donde se utilicen; no imponer hojas ni clases de otro portal.
Conservar IDs, nombres, rutas, eventos, CSRF, campos ocultos, validación y metadatos. Homologar presentación sin copiar permisos ni lógica. Mantener etiquetas, foco y teclado.
En tablas conservar filtros, orden, paginación, columnas, selección y exportaciones autorizadas. Verificar alineación en paneles, modales y pestañas sin duplicar instancias ni peticiones.
En reportes identificar periodo, vendedor, moneda, unidades y alcance. Mantener coherencia entre tablas, gráficas y exportación y distinguir carga, vacío y error. Para gráficas consultar [ECharts](../echarts/SKILL.md).
Mantener navegación y submenú activo con permisos propios. Comprobar escritorio, móvil, temas, contraste, títulos largos, controles dinámicos y disabled/readonly con datos sintéticos. No cambiar SQL ni conectar a producción por una corrección visual; documentar pruebas y límites.

Aplicar el [estándar obligatorio de labels](../../rules/controlesforms.md#labels-estandar) en todos los módulos actuales y nuevos, incluido Login: fuera de la plantilla 13 px, peso 600, interlineado 1.5 y colores de tema de la regla, con la familia de la vista. Usar form-labels.css y sus variables; mantener su carga compartida y su capa de precedencia. Cubrir labels sin clases, filtros, DataTables y modales dinámicos sin copiar iconos ajenos ni alterar las medidas de los controles. Conservar colores semánticos de botones, errores e indicadores obligatorios.

Usar el [tamaño y diseño estándar de input, select y textarea](../../rules/controlesforms.md#campos-estandar) en todos los módulos actuales y nuevos, incluido Login. Reutilizar form-controls.css y --lfm-control-*; cubrir campos sin clases, Select2, input-group, filtros y modales dinámicos. Conservar las excepciones funcionales de textarea/listas, originales ocultos de Select2 y controles nativos especiales; no reemplazar estas bibliotecas ni crear estilos por módulo.
Aplicar el fondo blanco normal en input, textarea y select/Select2 en ambos temas, con texto oscuro legible. Reservar el borde azul claro y halo suave para foco (o Select2 abierto), y restaurar borde neutro y ausencia de sombra al salir. Conservar estados de validación y readonly/disabled; usar los valores y excepciones de la regla central, también en Login y controles dinámicos.

Conservar un solo panel, filtros compactos, menús sin recorte y desplazamiento local.

En tablas actuales y nuevas, comprobar las correcciones de la regla central con CSS real del módulo: filtros cuadrados de 34 px también fuera del wrapper en FixedHeader, búsqueda de 175 px aun con flex/ancho 100% local, y superficies existentes legibles en oscuro. Revisar texto semántico, pestañas, selección, paginación y etiquetas claras con texto oscuro; no añadir panel interior ni alterar visibilidad de exportadores. Reutilizar localización española comprobada.

Aplicar la sección de paginación activa legible de la regla central: colores activos según la plantilla en reposo, hover, foco y pulsación, en claro/oscuro. Corregir únicamente su CSS compartido sin alterar medidas globales de botones, navegación ni permisos.

En todos los módulos actuales y nuevos con `.lfm-modulo`, usar MS Reference Sans Serif con Arial y sans-serif como alternativas. Aplicar 11 px y peso 500 a etiquetas de formulario, 12 px a contenido, campos, botones, pestañas, textos de tarjetas, tablas y paginación, 14 px a títulos de sección y 18 px con peso 700 a cifras de tarjetas KPI. Esta escala prevalece sobre las medidas generales de texto. Conservar iconos, dimensiones funcionales y estados.
En la nueva plantilla, seguir [DataTables de Proyecto de Venta](../../rules/datatables.md#tablas-modulares). La barra superior adaptable reúne cantidad, acciones autorizadas, búsqueda y paginación. Mostrar el conteo y la selección debajo de la tabla. Fuera de la nueva plantilla conservar la paginación inferior de Órdenes de Compra Clientes.

En las DataTables de la nueva plantilla, aplicar el [estándar de Ver Detalle](../../rules/datatables.md#ver-detalle). Usar 28 px de altura mínima y texto de 12 px con peso 400. Mantener fondo transparente, borde suave y foco visible en ambos temas.

Al trabajar con navegación, aplicar el [estándar del menú lateral](../../rules/controlesforms.md#menu-lateral) en todos los módulos actuales y nuevos. Usar MS Reference Sans Serif en el título de 14 px, las opciones y submenús de 12 px y la versión de 11 px. Permitir que los nombres largos ocupen varias líneas.

Al modificar el acceso o sus estilos compartidos, aplicar el [estándar del Login](../../rules/controlesforms.md#login). Conservar panel, marca, contraste, escala de 11, 12 y 14 px, foco y distribución adaptable del formulario.
