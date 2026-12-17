---
trigger: always_on
---
# Formularios y controles web — LFM Control

## Recursos e identidad
Tomar como referencia las vistas vigentes y Template. Reutilizar layout, menú, encabezados, paleta, iconos y las versiones de Bootstrap, jQuery, Select2 y DataTables realmente cargadas.
La familia de texto se define en `Assets/app/css/font-family.css` y se carga mediante `Template/font_family.php`. Reutilizar las escalas y variables de `variables.css`, `typography.css` y `reports.css`. Limitar estilos particulares al módulo y conservar el diseño instalado; no introducir clases hm-* ni hojas de otro proyecto.
Revisar datatable-style.css y select2-style.css donde estén cargados. No asumir helpers de layout, form-standard.css, module-header.css ni tests inexistentes.

<a id="tipografia-estandar"></a>
## Fuente estándar para todos los módulos
En todos los módulos actuales y nuevos con `.lfm-modulo`, usar MS Reference Sans Serif con Arial y sans-serif como alternativas. Aplicar 11 px y peso 500 a etiquetas de formulario, 12 px a contenido, campos, botones, pestañas, textos de tarjetas, tablas y paginación, 14 px a títulos de sección y 18 px con peso 700 a cifras de tarjetas KPI. Esta escala prevalece sobre las medidas generales de texto. Conservar iconos, dimensiones funcionales y estados. Reutilizar las variables de lfm-modulo.css. Revisar también detalle, estados, adjuntos y contenido generado por JavaScript. Las etiquetas internas de la barra de DataTables usan 12 px.

Todos los módulos actuales y nuevos con `.lfm-modulo` usan `"MS Reference Sans Serif", Arial, sans-serif`. La hoja compartida `Assets/app/css/lfm-modulo.css` define en esa raíz tanto `--font-family-base` como `--font-family-report`. Aplicar esta familia también a controles dinámicos, modales y cabeceras flotantes de la vista, incluso si se montan fuera de la raíz. Fuera de la nueva plantilla se conserva la familia general del portal, salvo en el menú lateral compartido.

- **Base general:** `Assets/app/css/font-family.css` establece `--font-family-base: Arial, Helvetica, sans-serif` y el alias compatible `--font-family-report: var(--font-family-base)`. Usar esas variables en CSS propio; no redefinirlas por módulo ni añadir Inter, Roboto, Poppins, Montserrat u otras familias de texto salvo solicitud explícita del usuario.
- **Carga compartida:** reutilizar `Template/font_family.php` en las entradas PHP, tanto dentro del portal como en vistas independientes. Comprobar que las vistas nuevas y sus componentes dinámicos reciban la hoja común. Mantener su revisión de contenido para evitar caché obsoleta y comprobar que estilos del tema o del módulo no sustituyan la familia.
- **HTML estático:** los manuales y otras entradas sin PHP deben enlazar la misma hoja con una ruta relativa válida. No duplicar la pila en hojas locales cuando el documento pueda utilizar el recurso común.
- **Correo y PDF:** cuando el cliente o motor no soporte variables CSS ni la hoja compartida, declarar literalmente `font-family: Arial, Helvetica, sans-serif;` en la plantilla compatible. No instalar fuentes ni activar descargas para cumplir este estándar; distinguir la familia configurada de la fuente disponible en cada motor.
- **Canvas y gráficas:** aplicar la familia calculada del portal a las opciones de texto de la biblioteca, incluidos títulos, ejes, leyendas y tooltips cuando corresponda. En ECharts usar `fontFamily` con la familia del contenedor de la gráfica; CSS por sí solo no modifica el texto dibujado en canvas.
- **Iconos y diseño:** preservar Font Awesome, Boxicons, Dropify y otras fuentes de iconos comprobadas, incluidos sus pseudoelementos. La unificación de familia no autoriza cambiar tamaños, pesos, interlineado, colores, espaciado, controles, permisos o lógica comercial.
- **Recursos:** no añadir Google Fonts, CDN, paquetes ni fuentes remotas para texto. No editar distribuciones de terceros para reemplazar su tipografía; corregir la herencia y las reglas de la aplicación.

Al trabajar en un módulo existente o crear uno nuevo, comprobar la familia efectiva en sus etiquetas, campos, botones, tablas, filtros, modales y estados dinámicos. Incluir escritorio/móvil y temas soportados; revisar iconos y conservar las medidas y los estados funcionales previos. Usar datos sintéticos y no conectarse a producción para validar tipografía. Este estándar se aplica al alcance solicitado; no autoriza modificaciones de módulos ajenos como efecto secundario.

<a id="labels-estandar"></a>
## Etiquetas de campos — estándar común
Este estándar es obligatorio para todos los módulos actuales y nuevos, incluido Login y sus etiquetas Usuario, Contraseña y Recordarme. Usar el estilo de la referencia de Órdenes de Compra Clientes: familia de la vista, tamaño `13px` y peso `600` fuera de la plantilla, `11px` y peso `500` en la plantilla y el Login, interlineado `1.5` y color claro `#008DAF`. En modo oscuro usar `#58C6DE` para mantener legibilidad sobre las superficies del tema.
Reutilizar `Assets/app/css/form-labels.css`, cargado desde `Template/font_family.php`, y las variables `--lfm-label-font-size`, `--lfm-label-font-weight` y `--lfm-label-color`. La hoja cubre elementos label y las clases form-label, control-label, filter-label y col-form-label, incluidos controles y modales dinámicos. Las entradas HTML estáticas deben enlazar la misma hoja con una ruta relativa válida. Mantener la capa `lfm-form-labels` y la revisión del recurso compartido para que las utilidades o estilos locales no sustituyan el estándar ni permanezcan versiones antiguas en caché. No duplicar reglas por módulo ni introducir excepciones inline.
Conservar for/id, campos, validaciones, estados, clic de checkboxes/radios y fuentes de iconos. Mantener los colores semánticos de etiquetas que actúan como botones y avisos de error, así como los indicadores de obligatoriedad. No copiar iconos de la referencia a campos donde no correspondan ni cambiar el tamaño de los controles por homologar labels.
Validar la familia, tamaño, peso, interlineado y color calculados en navegador, con escritorio/móvil y temas soportados, incluyendo etiquetas sin clase, utilidades del tema, estilos locales, DataTables, modales y Login. No editar distribuciones de terceros ni conectarse a bases para comprobar presentación.

<a id="campos-estandar"></a>
## Campos input, select y textarea — estándar común
Este tamaño y diseño son obligatorios para todos los módulos actuales y nuevos, incluido Login (Usuario y Contraseña), filtros, tablas, modales y controles dinámicos. Reutilizar `Assets/app/css/form-controls.css`, cargado por `Template/font_family.php`, y sus variables `--lfm-control-*` y `--lfm-text-control-*`; no duplicar reglas por módulo ni crear excepciones inline salvo instrucción explícita del usuario.

- **Estado normal:** input de texto, textarea y select, incluido Select2, usan fondo blanco `#FFFFFF`, texto `#1E293B`, placeholder `#64748B`, borde neutro de `1px` y ninguna sombra. El borde normal es `#CBD5E1` en claro y `#60768C` en oscuro. El fondo blanco y el texto oscuro se conservan en ambos temas.
- **Con foco:** aplicar borde azul claro `#80BDFF` y sombra suave `0 0 6px rgb(0 123 255 / 20%)` en claro o `0 0 6px rgb(128 189 255 / 24%)` en oscuro. Usar el mismo acabado en input, textarea, select nativo y selección visible de Select2; en Select2 también mientras está abierto. El borde y halo deben ofrecer una indicación visible al navegar con teclado.
- **Al perder el foco:** recuperar el borde neutro y eliminar completamente la sombra cuando Select2 tampoco esté abierto. Hover por sí solo no activa este acabado.
- **Medidas:** familia de la vista, 14 px fuera de la plantilla y 12 px en la plantilla y el Login; peso 400; interlineado 20 px; altura de una línea 38 px; padding 8 px 12 px y radio 5 px. Mantener las excepciones de grupos y controles multilínea descritas más adelante.
- **Estados especiales:** conservar los bordes semánticos de válido/inválido y las superficies y colores diferenciados de readonly/disabled, con texto legible. El fondo blanco normal no sustituye esos estados ni muestra auxiliares ocultos o redimensiona controles nativos especiales.

Los textarea conservan sus filas, valores y capacidad multilínea, con altura mínima 96 px; los selects múltiples o de lista también admiten altura automática desde 96 px. No convertirlos en controles de una sola línea. Mantener las dimensiones nativas de checkbox, radio, archivo, rango y color y ocultos los campos hidden y auxiliares accesibles de Select2.
Homologar la selección visible de Select2, búsqueda desplegable, selección múltiple y estados; no redimensionar sus búsquedas inline ni mostrar el select original. Conservar flechas, limpieza, chips y eventos. Alinear campos con adornos y acciones dentro de input-group, incluido Mostrar/Ocultar de Login, reservando espacio para texto e indicadores de validación.
Preservar IDs, for/id, nombres, tipos, valores, restricciones, rows, máscaras, calendarios, CSRF y controladores. Mantener foco visible, validación válida/inválida, readonly y disabled. El estándar visual no autoriza reescribir la lógica ni actualizar bibliotecas; usar la capa común lfm-form-controls para la precedencia y conservar las excepciones funcionales.
Comprobar fondo blanco y texto legible en reposo; borde neutro y ausencia de sombra; borde azul y halo al enfocar mediante clic y teclado; retorno al estado normal al desenfocar y cerrar Select2. Cubrir input, textarea y select nativo/Select2, incluido Login, sin foco inicial ni hover que simulen el estado enfocado. Comprobar además tamaños y estilos calculados, escritura, selección/limpieza, multilinea, mensajes, visibilidad de auxiliares y asociaciones de labels con datos sintéticos, en escritorio/móvil y temas soportados. No conectarse a bases para validar presentación. Las entradas HTML estáticas deben enlazar la misma hoja con una ruta relativa válida.

<a id="pestanas-estandar"></a>
## Pestañas activas e inactivas — estándar común

Usar como referencia las pestañas de los reportes por cliente y vendedor de Almacén / Pases de Salida (`#reportesTabs` en `Assets/app/css/almacen_pases_salida.css`). En módulos actuales y nuevos, conservar la familia de la vista y usar 12 px en la plantilla `.lfm-modulo`.

| Estado | Texto e icono | Fondo | Peso | Borde inferior |
| --- | --- | --- | --- | --- |
| Activa | `var(--lfm-activo)` | `var(--lfm-panel)` | 600 | 3 px sólido en `currentColor` |
| Inactiva | `var(--lfm-secundario)` | `var(--lfm-fondo)` | 400 | 3 px sólido transparente |

En tema claro, la activa lleva texto azul institucional sobre blanco y la inactiva, texto gris sobre fondo grisáceo. En oscuro, reutilizar los valores del tema de `Assets/app/css/lfm-modulo.css`. Los iconos heredan el color de la pestaña. Eliminar los bordes superior y laterales y reservar el mismo espacio inferior en ambos estados para evitar saltos.

Al cambiar de pestaña, comprobar que solo la opción del panel visible tenga `.active` y `aria-selected="true"`. Las demás conservan `aria-selected="false"` y siguen disponibles. Mantener el foco visible, la navegación por teclado y la asociación entre pestaña y panel. Verificar ambos temas y la alineación de las tablas al alternar paneles.

<a id="tarjetas-kpi"></a>
## Tarjetas KPI — estándar general del proyecto

Aplicar a todos los módulos actuales y nuevos, con o sin la nueva plantilla. La referencia visual es el resumen ejecutivo de Pases de Salida en `Assets/app/css/almacen_pases_salida.css`. Conservar la familia tipográfica de cada vista y reutilizar estilos compartidos sin depender de identificadores de ese módulo.

- Colocar el nombre del indicador arriba a la izquierda y el icono de 16 px a la derecha, centrado en un recuadro de 30 × 30 px con radio de 8 px. Usar 12 px para el nombre y la descripción secundaria, alineada al pie.
- Usar Proyecto de Venta como referencia para el tamaño de las cifras y reutilizar la clase `lfm-kpi-valor` de `font-family.css` en tarjetas nuevas. Mostrar la cifra a 18 px, peso 700, interlineado 1.4 y espaciado normal. Permitir el ajuste de cantidades largas sin recortar importes ni unidades.
- Aplicar fondo suave, borde de 1 px, borde superior de 3 px del color de la cifra y del icono, radio de 10 px, relleno de 14 px, separación interna de 8 px y sombra suave.
- Distribuir hasta cuatro tarjetas por fila con separación de 12 px. Usar dos columnas hasta 1100 px y una hasta 420 px. Ajustar la distribución al espacio disponible y agrupar indicadores relacionados.
- Usar los siguientes pares de color de acento y fondo. Identificar siempre el significado con texto.

| Significado | Claro | Oscuro |
| --- | --- | --- |
| Total o información | #075985 / #f0f7fc | #9ad7f4 / #203448 |
| Atención o pendiente | #75560b / #fff9eb | #ead69b / #383427 |
| Completado o en tiempo | #146c43 / #eaf6ef | #b7dfc6 / #243d32 |
| Crítico o vencido | #8b3540 / #fff4f5 | #edbac3 / #382a36 |

Cuando la tarjeta filtre datos, usar un botón accesible en toda su superficie, foco visible, borde interior activo de 2 px y `aria-pressed`. Verificar en ambos temas que el conteo corresponda al filtro. Mantener las tarjetas informativas sin interacción y respetar los cálculos y permisos de cada módulo.

## Formularios y acciones
En las DataTables de la nueva plantilla, aplicar el [estándar compacto de Ver Detalle](datatables.md#ver-detalle) a las acciones de fila de módulos actuales y nuevos. Su altura mínima es de 28 px y el texto usa 12 px con peso 400. Esta excepción prevalece sobre las medidas generales de botones.

Conservar IDs, nombres, métodos, rutas, eventos, campos ocultos, CSRF, validaciones y contratos PHP/JavaScript. Mantener etiquetas visibles, foco, acceso por teclado y valores tras errores. Verificar el control real antes de cambiar for/id.
Distinguir la acción principal y reutilizar avisos/modales existentes. No asumir nombres de helpers de otros sistemas. Mostrar acciones según permisos y comprobarlos en backend. Confirmar operaciones destructivas; cerrar un modal no equivale a cancelar un documento.
Agrupar por flujo comercial; no trasladar controles de escritorio ni reglas clínicas al portal.

## Tablas, filtros y reportes
En la nueva plantilla, seguir [DataTables de Proyecto de Venta](datatables.md#tablas-modulares). La barra superior adaptable reúne cantidad, acciones autorizadas, búsqueda y paginación. Mostrar el conteo y la selección debajo de la tabla. Dentro de la plantilla prevalecen sus medidas y colores de controles de tabla, incluidos los clones. En las demás vistas se conserva el diseño de Órdenes de Compra Clientes.
Conservar filtros, selección, orden, paginación y exportaciones autorizadas. Comprobar columnas y alineación al mostrar pestañas, modales o paneles ocultos; ajustar cuando el contenedor sea visible usando la API instalada, sin duplicar instancias, listeners ni peticiones.
No exportar HTML de acciones ni datos fuera del alcance autorizado. Mantener estados vacío, carga y error; no ocultar fallos de consulta con ceros.
Alinear importes y cantidades e indicar moneda y unidad. Separar monedas o usar la conversión comercial verificada; no sumar unidades incompatibles ni inventar tipos de cambio. Ordenar fechas por su valor real.
Distinguir cotizado, colocado, pedido, facturado y cancelado según campos y estatus reales. Usar alcance coherente de fechas y vendedor en indicadores, gráficas, tablas y exportaciones y explicar diferencias intencionales. Evitar duplicar proyectos o partidas por JOIN.
Mostrar progreso real, deshabilitar temporalmente acciones en proceso y restituirlas ante error. No sustituir prevención backend de duplicados por un botón deshabilitado.

<a id="menu-lateral"></a>
## Tipografía del menú lateral compartido

En todos los módulos actuales y nuevos, incluso fuera de `.lfm-modulo`, el menú de `Template/aside.php` usa `"MS Reference Sans Serif", Arial, sans-serif`. Esta regla prevalece sobre la fuente general dentro de `#sidebar-left`. Reutilizar las variables y los selectores de `Assets/app/css/font-family.css` cargados mediante `Template/font_family.php`.

| Elemento | Tamaño | Peso |
| --- | --- | --- |
| Panel de Administración | 14 px | 600 |
| Opciones principales y submenús | 12 px | 400 |
| Versión del sistema | 11 px | 400 |

Mantener espaciado normal en el título y los enlaces. Permitir saltos de línea en submenús largos. Preservar las fuentes y dimensiones de iconos, colores de tema, foco, navegación, expansión, estado activo y permisos. Comprobar que los textos se lean sin recortes tanto en vistas anteriores como en la nueva plantilla.

## Menú y módulos
Reutilizar Template/aside.php y Config/Modulos.php. Menú y página deben verificar el permiso de lectura propio; conservar expansión del padre y submenú activo.
Cuando corresponda y el entorno esté autorizado, comprobar nombre, descripción, etiquetas, breadcrumb, vista y recursos de ssf_modulos. No registrar módulos ni conceder permisos al renderizar vistas.

## Accesibilidad y adaptación
Comprobar escritorio, tablet y móvil, con scroll local en tablas anchas y acciones esenciales accesibles. Mantener nombres accesibles, foco y gestión de foco de modales; no depender solo del color para estatus o errores.
Respetar temas soportados y contraste de al menos 4.5:1 para texto normal sobre su fondo efectivo. Cubrir hover, foco, selección, validación, disabled/readonly, menús y componentes dinámicos. No aplicar filtros globales de brillo ni recolorear logos; conservar filtros y valores al alternar tema.
Para ECharts aplicar [la regla de gráficas](echarts.md); el CSS exterior no garantiza que el canvas cambie de tema.

## Validación
Usar datos sintéticos para revisar disposición, filtros, controles, acentos, estados, temas y exportaciones. Ejecutar pruebas disponibles del módulo y separar validación estática de funcional. Una corrección visual no autoriza conectar a producción ni cambiar SQL o lógica comercial.

## Plantilla general de módulos LFM
Usar docs/plantilla-modulo/vista.php.example y su README.md en la raíz de lfm_admin como referencia al crear o actualizar vistas. Cargar Assets/app/css/lfm-modulo.css entre header_01 y header_02. Usar content-body lfm-modulo, barra de marca LFM Control de 58 px con enlace a Inicio y ruta, marco adaptable de 1360 px, h1 y paneles separados 12 px. Reutilizar la carga y los pies del portal. En informes separar filtros, estado, resultados y gráficas con filtros independientes cuando corresponda. Mantener MS Reference Sans Serif, campos, botones y DataTables aprobados, identificadores, eventos, permisos y lógica comercial. Aplicar el marco solo a las vistas incluidas en la tarea. Comprobar cabecera fija, menú, teclado, ambos temas y móvil con datos sintéticos.

## Login

El Login usa la nueva plantilla en todas las actualizaciones. Su escala prevalece sobre los tamaños generales de etiquetas, campos y botones. La referencia es `Views/Login/login.php` con `Assets/app/css/login.css` y `Assets/app/js/login.js`.

- Mantener `Template/font_family.php`, después `Assets/app/css/lfm-modulo.css` y finalmente `login.css`. Reutilizar las variables compartidas en `.content-body.lfm-modulo.lfm-login`. Limitar los ajustes propios a esta pantalla.
- Conservar el fondo industrial `login9.jpg` a pantalla completa y el panel centrado de hasta 440 px, sin menú lateral. Mantener la cabecera azul marino `#142940`, el logotipo `logo_ini.png`, el título «Iniciar sesión», la línea inferior turquesa y el pie legible sobre fondo oscuro.
- Usar `"MS Reference Sans Serif", Arial, sans-serif`. Título de 14 px en negrita, etiquetas Usuario, Contraseña y Recordarme de 11 px con peso 500, campos, acciones y texto de 12 px. Conservar las fuentes de iconos y los colores de etiquetas de cada tema.
- Usuario y Contraseña tienen 38 px de alto, fondo blanco y borde neutro sin sombra en reposo. Aplicar el borde `#80BDFF` y el halo suave solo con foco, respetando los estados de validación. No forzar el foco inicial. Mantener los iconos y reservar espacio para Mostrar/Ocultar sin superponer el texto ni desplazar el botón al mostrar errores.
- Mantener Recordarme a la izquierda e Ingresar como acción principal de 38 px a la derecha. En pantallas de hasta 360 px, colocar Ingresar a todo el ancho. Permitir zoom y desplazamiento vertical. Conservar el orden de teclado, foco visible y asociaciones de etiquetas. Omitir la leyenda de duración del acceso retirada por el usuario.
- Preservar `#form`, el POST a `Login/validaAcceso`, los nombres `email`, `pass`, `token` y `recordarme`, el autocompletado y el token CSRF. Mostrar/Ocultar debe ser un botón accesible que no envíe el formulario. Volver a ocultar la contraseña al enviar. Conservar la validación, el bloqueo de doble envío y la recuperación ante errores o espera agotada.
- Verificar en navegador con datos ficticios, en escritorio y móvil, en claro y oscuro. Comprobar estilos calculados, contraste, ausencia de recortes, teclado, errores visibles y reintento. Confirmar que Recordarme envía `1` al marcarse y se omite al desmarcarse. Separar la prueba visual de las pruebas de autenticación y sesión.
