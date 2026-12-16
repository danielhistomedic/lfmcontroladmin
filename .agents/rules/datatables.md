---
trigger: model_decision
description: DataTables de la nueva plantilla LFM y compatibilidad con vistas anteriores.
---
# DataTables de LFM Control

<a id="tablas-modulares"></a>
## Nueva plantilla de módulos actuales y nuevos

La referencia son las tablas de Proyectos y Partidas de `Views/Seguimiento/proyecto_venta.php`. Dentro de `.lfm-modulo` prevalece esta sección sobre las medidas, colores y posiciones anteriores. Reutilizar `Assets/app/css/lfm-modulo.css` y `LfmTables.create()` de `Assets/app/js/datatable-layout.js`. El gestor añade `.lfm-tabla-modulo` antes de medir para mantener el estilo en scrollX y FixedHeader.

- Usar un solo panel. La barra superior flex permite saltos de línea, separación y margen inferior de 8 px. Ordenar cantidad, Excel y Columnas según autorización, búsqueda de 175 px y paginación. Dejar conteo y selección debajo. Mantener el desplazamiento horizontal dentro de la tabla.
- Aplicar la [escala de la plantilla](controlesforms.md#tipografia-estandar). Usar MS Reference Sans Serif a 12 px en toda la tabla, incluidos títulos de columna con peso 600, filtros, acciones, etiquetas de barra, conteo y páginas. Conservar filtros cuadrados de 34 px. Selector de cantidad, botones de barra y enlaces de página con altura mínima de 38 px y radio de 6 px. Separar las páginas 4 px.
- Celdas con padding de 8 px vertical y 7 px horizontal, sin bordes laterales. En claro, cabecera #EEF4FA con texto #324B65, filas blancas, hover #F5F8FC y selección #EAF3FC. En oscuro, cabecera #263C55 con texto #EDF3FB, filtros sobre #202B3A con campos #263242, filas #202B3A y #293646, hover #32465C y selección #1E527E o #28618E al apuntar.
- Mantener la página activa legible en reposo, hover, foco y pulsación. En claro usar texto #155A9B sobre #EAF3FC con borde #3579B6. En oscuro usar blanco sobre #1764A5 con borde #9ACEFF. Conservar foco visible, aria-current, estados deshabilitados y contraste mínimo 4.5:1.
- Validar los dos temas y anchos de escritorio y móvil con datos sintéticos. Comprobar encabezados clonados, pestañas, tablas de detalle, cambio de página y ausencia de paginación duplicada. Mantener filtros, permisos, exportaciones, consultas y paginación local o remota del módulo.

<a id="ver-detalle"></a>
### Ver Detalle en filas de DataTables

En todos los módulos actuales y nuevos con `.lfm-modulo`, la acción de fila «Ver Detalle» sigue la referencia de `.btnVerDetalleProyecto` en `Assets/app/css/seguimiento_proyecto_venta.css`. Esta excepción a las medidas generales de botones se limita a esa acción. Las herramientas superiores, paginación y otras acciones conservan sus propias reglas.

- Usar MS Reference Sans Serif de 12 px, peso 400, interlineado de 20 px, altura mínima de 28 px, padding de 3 px vertical y 8 px horizontal y gap de 2 px. Mantener el icono de ojo y el texto visible.
- En reposo usar texto de acento legible, fondo transparente, borde suave de 1 px y sin sombra. Al pasar el cursor o recibir foco visible, aplicar fondo suave y borde del color del texto. Para teclado añadir contorno de 2 px con separación de 2 px. Usar los colores del tema en claro y oscuro.
- Conservar eventos, atributos de fila, accesibilidad y permisos. Verificar el resultado después de cada redibujado, incluso si JavaScript añade clases de acción principal. No añadir acciones a listados que carezcan de ellas.

## Vistas fuera de la nueva plantilla

Conservar el diseño de Órdenes de Compra Clientes en las vistas sin `.lfm-modulo`. Las siguientes secciones de composición, tipografía, controles y paginación describen ese diseño. Las tablas HTML con navegación propia conservan su contrato.

## Composición aprobada
Conservar el contenedor o tarjeta de la vista. El wrapper de DataTables no añade tarjeta, borde, sombra, fondo ni padding interior adicionales, ni cambia títulos/KPIs del módulo.
La fila superior ordena los controles así: «Mostrar [cantidad] registros» a la izquierda, Excel y Columnas a continuación, búsqueda a la derecha. Usar grid `auto auto minmax(175px, 1fr)`, alineado al centro, separación 20 px y margen inferior 6 px. El buscador ocupa 175 px y se alinea al extremo derecho. Las herramientas permanecen en el flujo; evitar coordenadas absolutas.
Después de la tabla y su scroll horizontal, mostrar conteo y selección (margen superior 10 px). La paginación va en una línea inferior, alineada a la derecha, con margen superior 18 px. No juntar conteo y paginación en una sola fila.
En ancho menor de 768 px, apilar los controles en una columna, con separación 12 px; permitir que la paginación se adapte. El scroll horizontal pertenece al cuerpo de DataTables. El contenedor exterior permite desplegar Columnas sin recortarlo ni crear un segundo scroll vertical que oculte los controles.

## Tipografía, cabeceras y filas
Usar [la familia de la vista (MS Reference Sans Serif en la nueva plantilla)](controlesforms.md#tipografia-estandar). La primera fila de títulos tiene fondo `#00809F`, texto blanco, centrado, 12 px, peso efectivo 500 y padding 8 px 21 px 8 px 10 px (incluye la reserva para indicadores de orden), comprobados en navegador sobre el piloto aprobado. Aplicar el mismo acabado a los clones de scroll/FixedHeader; la cabecera interna de medición tiene altura efectiva cero.
El cuerpo usa 13 px, padding 7 px 10 px, interlineado 1.4 y alineación vertical al centro, con bordes suaves `#CBD5E1`, filas alternadas y hover. Conservar alineación y pesos semánticos de cada columna; importes a la derecha con cifras tabulares y moneda identificada. Los estados combinan texto y color, conservando su significado propio.
Respetar claro/oscuro y mantener contraste de filas, selección, badges y menús. En oscuro usar superficies del tema, borde `#53657D`, texto `#EDF2F7` y texto secundario `#CBD5E1`. La cabecera turquesa conserva texto blanco.

## Controles de DataTables: excepción aprobada al formulario general
Estas medidas se limitan al wrapper de la tabla y a sus clones de cabecera flotante; el resto de formularios y Login mantiene sus estándares de labels/campos.
- Texto de «Mostrar … registros» y búsqueda: 12 px, peso 400, tono secundario `#475569` en claro o `#CBD5E1` en oscuro.
- Selector de cantidad: 80 px de ancho, 38 px de alto, esquinas rectas.
- Búsqueda global: 175 px de ancho, 38 px de alto, esquinas rectas, placeholder «Buscar...» y nombre accesible aunque no haya texto visible de label.
- Segunda fila de cabecera: filtros de 34 px de alto, texto 14 px, padding 6 px 8 px y esquinas rectas. La celda de acciones se conserva sin input para mantener índices.
- Mantener fondo blanco y texto oscuro de los [campos comunes](controlesforms.md#campos-estandar); borde neutro y sin halo en reposo. Solo con foco, borde azul claro `#80BDFF` y sombra suave. Preservar validación, readonly/disabled y tipos especiales.
Definir las excepciones en la capa `lfm-dt-controls`, cargada antes de las capas generales de labels/campos, con selectores del wrapper y, para clones fuera de él, de `table.lfm-datatable.fixedHeader-floating` o `.fixedHeader-locked`; no cambiar las variables globales ni los botones del portal. Conservar colores y comportamiento propios de Excel/Columnas.

## Paginación activa legible
La página activa de la paginación mantiene texto blanco #FFFFFF sobre fondo y borde turquesa #00809F en ambos temas y en reposo, hover, foco y pulsación; el número nunca debe tomar el mismo color del fondo ni desaparecer. Resolver la cascada en datatable-layout.css, dentro de lfm-dt-table y limitada a .lfm-dt-wrapper .page-item.active > .page-link; conservar el indicador de foco, aria-current, navegación, tamaños y estados inactivos/deshabilitados. Comprobar el texto y su contraste efectivo (mínimo 4.5:1), no solo la existencia del botón o el cambio de página.

## Correcciones comunes
Aplicar a ambas variantes respetando la escala, los colores y la distribución de cada una.
Mantener filtros de 34 px de altura y altura mínima, padding 6 px 8 px y radio cero también cuando FixedHeader saque la cabecera del wrapper (estados floating y locked). El estilo general de formularios no debe devolverlos a 38 px ni redondearlos.
La búsqueda conserva 175 px de ancho, 38 px de alto y radio cero en escritorio y móvil, incluso dentro de modales/pestañas con CSS local de ancho 100% o flex. Resolver la cascada y el encogimiento/crecimiento flex desde datatable-layout.css; no duplicar reglas por módulo ni modificar controles ajenos a la tabla.
En oscuro, adaptar las superficies existentes de tarjeta, panel de tabla y modal, sus encabezados neutros, pestañas, bordes, texto normal/secundario, selección y paginación. Usar superficie principal #1D2735 y secundaria #253346 con los colores de texto/borde indicados arriba; conservar los encabezados con color funcional. No crear una tarjeta interior ni recolorear toda la página por corregir una tabla.
Comprobar el fondo efectivo de badges y botones: las etiquetas de fondo claro/blanco o amarillo con texto oscuro conservan ese texto oscuro (#1E293B), incluso dentro de celdas oscuras o seleccionadas. Evitar blanco sobre blanco; conservar colores semánticos y estados propios. No cambiar visibilidad, habilitación ni tamaños globales de botones.
Usar la localización española ya cargada por la plantilla (idioma_espanol cuando exista). Antes de usar language.url comprobar que el archivo local exista y se sirva; no introducir rutas inexistentes como Assets/vendor/datatable/es-ES.json ni peticiones externas para traducir controles.

## Integración común
Usar `LfmTables.create($(selector), opcionesDelModulo)` de `Assets/app/js/datatable-layout.js`. El CSS es `Assets/app/css/datatable-layout.css`, cargado por `Template/font_family.php`; el JS se carga después de DataTables/extensiones en `Template/footer_01.php`. Mantener revisión de contenido/caché de estos recursos. Las recuperaciones de API siguen siendo `$(selector).DataTable()`.
Reutilizar DataTables 1.13.6 y las extensiones locales comprobadas en la plantilla (Bootstrap 5, Buttons 2.4.1, Select, FixedHeader, JSZip). No instalar otra distribución ni migrar a DataTables 2 por diseño. El helper organiza las ranuras del DOM y conserva aliases usados por estilos/permisos especializados, como `declinados-buttons`.
Usar encabezado fijo y scroll horizontal local en listas equivalentes, conservando todas las columnas disponibles; desactivar el colapso automático de Responsive para ese patrón. La visibilidad elegida mediante Columnas sí se conserva. Al mostrar modales/pestañas ajustar anchos/FixedHeader sin redraw que repita consultas.
Las listas locales comienzan con 5 filas y menú 5/10/25/50/100/Todos. Las remotas conservan su longitud y menú propios; no añadir «Todos» ni cambiar a carga completa. Conservar la selección declarada por el módulo, su orden comercial, callbacks, estados de carga/vacío/error y búsquedas al recargar según su flujo.

## Filtros, datos y exportaciones
Mantener correspondencia de `thead` con `columns.data` y respuesta real. La segunda fila permite búsqueda por columna con nombre accesible «Filtrar …». Reutilizar eventos especializados y sus omisiones; no añadir filtros que el backend no admite. Completar una fila simple cuando falte; conservar cabeceras agrupadas con colspan/rowspan. No duplicar filtros, eventos, instancias o botones al reconstruir la tabla. Evitar que clic/teclado en filtros dispare el ordenamiento. Los filtros nuevos tienen debounce, mayor en carga remota.
Conservar IDs, tipos, renderizadores, URLs, parámetros, envoltorios JSON y alcance comercial. Las columnas de acciones no son ordenables ni filtrables. Mantener orden por valores reales de fechas/importes cuando el módulo lo define; no copiar el índice 6 o las 19 columnas de OCC a otra tabla. Escapar datos al generar HTML y conservar las representaciones ortogonales útiles para buscar/ordenar/exportar.
Conservar Excel existente y su autorización; la homologación no añade exportadores ni concede permisos. Mantener la ocultación inicial y habilitación por el flujo de permisos del módulo. Los exportadores genéricos usan columnas de datos visibles, excluyen acciones y HTML, con autofiltro y representación ortogonal de exportación. Mantener intactas las acciones de exportación especiales y su alcance (página, selección o detalle completo). Verificar las filas exportadas al combinar filtros/paginación/selección; no asumir que Buttons obtiene todas las páginas de una consulta remota.
Conservar Columnas y restauración de visibilidad; se puede ofrecer ese selector sin añadir Excel donde no existía exportación. Mantener los aliases necesarios para reglas que ocultan Excel en listas especiales. La visibilidad de botones no sustituye autorización backend. No crear permisos ni registros al abrir vistas.

## Validación
Comparar cada lista con la referencia de su plantilla con iguales datos sintéticos y hojas reales: orden/posición de controles, medidas, tipografía, cabeceras, ausencia de marco interior, conteo y paginación. Comprobar escritorio/móvil y ambos temas, scroll local y que Columnas no recorte ni desplace verticalmente los controles.
Probar filtros globales/por columna combinados, limpieza, selección, orden, paginación, visibilidad/restauración, Excel sin HTML/acciones, permisos y exportadores especiales según el cambio. Revisar reinicialización, duplicados y contratos de listas remotas sin nuevas consultas por ajuste visual. Validar sintaxis de PHP/JS y separar comprobaciones aisladas de recorridos con sesión/backend. No conectar a producción para validar presentación. Para cada tabla afectada, renderizar su vista/contexto y sus hojas compartidas, locales e inline reales con datos sintéticos; no basta un ejemplo del componente común. Revisar 1440 y 390 px en claro/oscuro, más 320 y 768 px cuando cambie adaptación. Cubrir cabecera flotante al desplazar, pestañas/modales visibles, selección, etiquetas de fondo claro, controles deshabilitados y pie de tablas largas. Registrar medidas calculadas, capturas y cobertura; comprobar que no se soliciten archivos de idioma inexistentes. Las cifras de una auditoría anterior no acreditan módulos o cambios posteriores.
