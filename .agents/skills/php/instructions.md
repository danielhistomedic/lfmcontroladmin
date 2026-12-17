# PHP 8.2 — LFM Control
Localizar bootstrap, configuración, autenticación, conexión y helpers. Leer el flujo completo antes de modificar.
Aplicar las reglas PHP, datos, seguridad y UTF-8. Reutilizar la arquitectura real, consultas preparadas y validadores existentes.
Separar validación, lógica comercial y renderizado siguiendo el patrón del módulo. No agregar strict_types globalmente ni alterar firmas sin revisar consumidores.
Manejar null, entradas inválidas, duplicados y errores. No exponer excepciones al navegador.
Conservar permisos, filtros, estatus y compatibilidad. Evitar reintentos de escrituras sin idempotencia; deshabilitar un botón no garantiza una única escritura.
Para optimizar, medir y eliminar trabajo repetitivo antes de cambiar conexiones o infraestructura.
Comprobar php -l en PHP 8.2 y casos funcionales relevantes; informar pruebas pendientes y archivos a reemplazar.

El portal usa MVC propio y autoload del Core más `vendor/autoload.php`, cargado por `Config/Config.php`. Revisar `composer.json` y `composer.lock` de la raíz y conservar el mapeo `Lib\` hacia `Libraries/Custom/` y su classmap. Contrastar el lock con `vendor/composer/`; no ejecutar actualizaciones ni reconstrucciones de vendor automáticamente. Conservar los modelos que extienden `Mysql` mediante la conexión central y la sesión existente; no crear conexiones directas desde vistas o controladores. Revisar propiedades declaradas en las clases modificadas para PHP 8.2.

Documentar obligatoriamente el código nuevo o modificado conforme a la regla PHP 8.2. Usar PHPDoc cuando corresponda para propósito, parámetros, retornos y excepciones propagadas; explicar reglas no evidentes y actualizar comentarios o PHPDoc desfasados en el mismo cambio.

Al homologar vistas, reutilizar los estilos realmente cargados y conservar bloques PHP, metadatos y atributos funcionales de controles. Cambiar asociaciones for/id solo después de verificar el control real; no modificar controladores ni modelos por un ajuste de presentación.

En módulos existentes y nuevos que generen presentación, aplicar la [fuente de la vista (MS Reference Sans Serif en la nueva plantilla)](../../rules/controlesforms.md#tipografia-estandar). Reutilizar la carga y los recursos comunes; no crear excepciones tipográficas por módulo ni modificar fuentes de iconos.

Al crear o modificar módulos con formularios, incluidos accesos independientes y Login, aplicar el [estándar común de labels](../../rules/controlesforms.md#labels-estandar). Reutilizar form-labels.css mediante Template/font_family.php; no añadir variantes por módulo ni cambiar contratos, for/id o controles por homologar etiquetas.

En módulos existentes y nuevos con captura o filtros, incluido Login, aplicar el [estándar común de campos](../../rules/controlesforms.md#campos-estandar). Reutilizar form-controls.css, sus variables y la carga compartida; no crear tamaños por módulo ni modificar contratos, tipos, valores o validaciones por un cambio visual.
Al crear o modificar vistas, incluido Login, garantizar la carga del estándar común: input, textarea y select/Select2 con fondo blanco normal, borde neutro y sin sombra; borde azul claro y sombra suave solo con foco (o Select2 abierto). Conservar texto legible en ambos temas y los estados de validación y readonly/disabled según la regla central.

Al construir vistas con listas usar el [diseño DataTables según la plantilla](../../rules/datatables.md), sus recursos compartidos y LfmTables.create(). Conservar IDs, columnas, renderizadores, rutas y contratos JSON; no cambiar consultas ni permisos por presentar la tabla. Mantener alias/clases usados por exportaciones especiales y la revisión de caché de los recursos.

Al modificar vistas de listas actuales o nuevas, conservar las correcciones de FixedHeader y búsqueda de ancho fijo también en modales/pestañas. Usar la localización española existente o verificar el archivo real antes de declarar language.url; no introducir rutas de traducción inexistentes. Mantener estos ajustes en recursos compartidos sin modificar PHP, consultas, contratos o permisos por una corrección visual.

Aplicar la sección de paginación activa legible de la regla central: colores activos según la plantilla en reposo, hover, foco y pulsación, en claro/oscuro. Corregir únicamente su CSS compartido sin alterar medidas globales de botones, navegación ni permisos.

En todos los módulos actuales y nuevos con `.lfm-modulo`, usar MS Reference Sans Serif con Arial y sans-serif como alternativas. Aplicar 11 px y peso 500 a etiquetas de formulario, 12 px a contenido, campos, botones, pestañas, textos de tarjetas, tablas y paginación, 14 px a títulos de sección y 18 px con peso 700 a cifras de tarjetas KPI. Esta escala prevalece sobre las medidas generales de texto. Conservar iconos, dimensiones funcionales y estados.
En la nueva plantilla, seguir [DataTables de Proyecto de Venta](../../rules/datatables.md#tablas-modulares). La barra superior adaptable reúne cantidad, acciones autorizadas, búsqueda y paginación. Mostrar el conteo y la selección debajo de la tabla. Fuera de la nueva plantilla conservar la paginación inferior de Órdenes de Compra Clientes.

En las DataTables de la nueva plantilla, aplicar el [estándar de Ver Detalle](../../rules/datatables.md#ver-detalle). Conservar el tipo de control, el nombre accesible, los atributos de la fila y el permiso de lectura al renderizar la acción compacta.

Al trabajar con navegación, aplicar el [estándar del menú lateral](../../rules/controlesforms.md#menu-lateral) en todos los módulos actuales y nuevos. Reutilizar Template/aside.php y la carga común de estilos. Conservar las condiciones de acceso y las rutas.

Al modificar el acceso o sus estilos compartidos, aplicar el [estándar del Login](../../rules/controlesforms.md#login). Preservar los identificadores, el POST, el CSRF, el autocompletado y el contrato de respuesta al modificar la vista.
