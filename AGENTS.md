# Agentes y reglas — LFM Control / lfm_admin

## Alcance y contexto
El proyecto es el portal comercial e industrial LFM Control. La aplicación revisada está en `C:\xampp\htdocs\lfm_admin`; esta carpeta de trabajo puede contener únicamente sus instrucciones. Comprobar la raíz que contiene `index.php`, `Controllers/`, `Models/` y `Views/` antes de editar código. No modificar otros proyectos por efecto secundario.
Los módulos comprobados incluyen ventas, seguimiento de proyectos y órdenes, almacén, reportes mensuales, recursos humanos, configuración y seguridad. No aplicar reglas de pacientes, censo, cirugías o expediente clínico a este portal.
Conservar los nombres reales de tablas, clases, campos y contratos compartidos, aunque procedan de otro sistema. El cambio de identidad de las instrucciones no autoriza renombrar identificadores ni migrar datos.
Compatibilidad objetivo: PHP 8.2, MySQL y HTML/CSS/JavaScript. Verificar la versión de MySQL y las extensiones disponibles; no aplicar reglas de WinForms, VB.NET ni Visual Studio al portal PHP.

## Arquitectura comprobada
- Rutas: `.htaccess`, `index.php` y `Libraries/Core/Load.php`; conservar controlador/método/parámetros y compatibilidad con subdirectorios.
- MVC propio: `Controllers/`, `Models/`, `Views/` y autoloads en `Libraries/Core/`. `Config/Config.php` carga `vendor/autoload.php`; Composer declara `Lib\` en `Libraries/Custom/`. Conservar ambas cargas y verificar manifiestos antes de cambiar dependencias.
- Datos: `Libraries/Core/Conexion.php` y `Mysql.php`, reutilizados por los modelos. No asumir conexiones administrativas adicionales ni selección de base por sesión. Identificar el destino real sin exponer credenciales ni conectarse para una revisión documental.
- Sesión y permisos: `Libraries/Core/Session.php`, `Helpers/Helpers.php` y `Config/Modulos.php`. Verificar permiso por acción y alcance de empresa, sucursal, vendedor o almacén según el módulo real.
- Módulos: `MenusModel` consulta `ssf_modulos`; los permisos por rol se consultan mediante `PermisosModel`. Un módulo nuevo requiere un ID comprobado, constante en `Config/Modulos.php`, metadatos coherentes y autorización backend propia. No crear registros ni conceder permisos al abrir páginas.
- Interfaz: `Template/`, `Assets/app/` y `Assets/vendor/`. Reutilizar los componentes cargados por cada plantilla y la familia definida en `font-family.css`, su carga mediante `Template/font_family.php` y las escalas de `variables.css`, `typography.css` y `reports.css`. No presuponer hojas ni clases copiadas de otro portal.
- Errores y respuestas: revisar `Helpers/LogErrors.php`, helpers y consumidores JavaScript antes de cambiar contratos.

## Tipografía estándar
En todos los módulos actuales y nuevos que usen la nueva plantilla, la fuente estándar es `"MS Reference Sans Serif", Arial, sans-serif`. La raíz `.lfm-modulo` la define en `Assets/app/css/lfm-modulo.css`. Fuera de esa plantilla, salvo el menú lateral compartido, se conserva `Arial, Helvetica, sans-serif`. Aplicar la [regla tipográfica central](.agents/rules/controlesforms.md#tipografia-estandar) al crear o modificar presentación.
Reutilizar `Template/font_family.php`, `Assets/app/css/font-family.css` y sus variables; conservar las escalas de títulos y las fuentes de iconos; los campos aplican las medidas del estándar descrito más adelante. Las etiquetas aplican el estándar de labels descrito a continuación. No introducir otra familia de texto ni fuentes remotas salvo instrucción explícita del usuario.

## Menú lateral compartido
Aplicar el [estándar del menú lateral](.agents/rules/controlesforms.md#menu-lateral) en todos los módulos actuales y nuevos, con o sin la nueva plantilla. Usar MS Reference Sans Serif a 14 px para Panel de Administración, 12 px para menús y submenús y 11 px para la versión.

## Escala de la nueva plantilla
En todos los módulos actuales y nuevos con `.lfm-modulo`, usar MS Reference Sans Serif con Arial y sans-serif como alternativas. Aplicar 11 px y peso 500 a etiquetas de formulario, 12 px a contenido, campos, botones, pestañas, textos de tarjetas, tablas y paginación, 14 px a títulos de sección y 18 px con peso 700 a cifras de tarjetas KPI. Esta escala prevalece sobre las medidas generales de texto. Conservar iconos, dimensiones funcionales y estados.

Aplicar el [diseño general de tarjetas KPI](.agents/rules/controlesforms.md#tarjetas-kpi) en todos los módulos actuales y nuevos, con o sin la nueva plantilla.

## Login
Aplicar el [diseño estándar del Login](.agents/rules/controlesforms.md#login) en toda actualización de acceso o de sus estilos compartidos. Usar la nueva plantilla con título de 14 px, texto y acciones de 12 px y etiquetas de 11 px con peso 500. Preservar Recordarme y el flujo de sesión.

## Labels estándar — módulos actuales y nuevos
Todos los módulos existentes y nuevos, incluido Login, deben aplicar el [estándar común de labels](.agents/rules/controlesforms.md#labels-estandar): familia de la vista, tamaño `13px` y peso `600` fuera de la plantilla, `11px` y peso `500` dentro de ella, interlineado `1.5` y color `#008DAF` en claro o `#58C6DE` en oscuro.
Reutilizar `Assets/app/css/form-labels.css`, cargado por `Template/font_family.php`, para formularios, filtros, tablas, modales y controles dinámicos, también cuando el label no tenga clases. Preservar asociaciones `for/id`, validaciones, estados, funcionamiento de checkboxes/radios e iconos. Mantener las excepciones semánticas de botones y avisos de error indicadas en la regla; no crear variantes por módulo salvo instrucción explícita del usuario.

## Campos estándar — módulos actuales y nuevos
Todos los módulos actuales y nuevos, incluido Login, deben aplicar el [estándar común de input, textarea y select](.agents/rules/controlesforms.md#campos-estandar), también en filtros, modales y controles dinámicos. El fondo normal es blanco `#FFFFFF` en ambos temas, con texto oscuro legible, borde neutro y sin sombra. Solo al recibir el foco se aplica borde azul claro `#80BDFF` con sombra azul suave; al perderlo se recupera el borde neutro y se elimina la sombra. Select2 usa el mismo acabado al enfocar o abrir la selección. Mantener los colores semánticos de validación y los estados readonly/disabled.
Los campos de una línea conservan altura `38px`, fuente de la vista de `14px` fuera de la plantilla y `12px` dentro de ella, peso `400`, interlineado `20px`, padding `8px 12px`, borde de `1px` y radio de `5px`. Los textarea y selects múltiples/de lista conservan su contenido multilínea y altura mínima `96px`.
Reutilizar `Assets/app/css/form-controls.css`, sus variables `--lfm-control-*` y la carga de `Template/font_family.php`. Mantener Select2, foco, validación, claro/oscuro, readonly/disabled, campos ocultos y controles nativos especiales conforme a la regla. No crear variantes por módulo ni modificar valores, restricciones, máscaras, eventos o contratos por homologar presentación, salvo instrucción explícita del usuario.

## DataTables — diseño aprobado
En las DataTables de la nueva plantilla, aplicar el [estándar compacto de Ver Detalle](.agents/rules/datatables.md#ver-detalle) a las acciones de fila de módulos actuales y nuevos. Su altura mínima es de 28 px y el texto usa 12 px con peso 400. Esta excepción prevalece sobre las medidas generales de botones.

En la nueva plantilla, seguir [DataTables de Proyecto de Venta](.agents/rules/datatables.md#tablas-modulares). La barra superior adaptable reúne cantidad, acciones autorizadas, búsqueda y paginación. Mostrar el conteo y la selección debajo de la tabla. Fuera de la plantilla se conserva la referencia de Órdenes de Compra Clientes. Reutilizar LfmTables.create(), los estilos compartidos y los contratos de cada módulo.

## Reglas
Leer las reglas relacionadas con el cambio:
- [Acceso a datos](.agents/rules/accesobasedatos.md).
- [Formularios y controles](.agents/rules/controlesforms.md).
- [DataTables: diseño aprobado](.agents/rules/datatables.md), para listas.
- [PHP y organización](.agents/rules/php82.md).
- [Seguridad](.agents/rules/seguridad.md).
- [UTF-8](.agents/rules/utf8.md).
- [Apache ECharts](.agents/rules/echarts.md), para gráficas.
Las instrucciones explícitas del usuario tienen prioridad sobre estas convenciones.

## Edición directa — preferencia compartida para todos los chats
El usuario autoriza editar directamente los archivos del proyecto real en `C:\xampp\htdocs\lfm_admin` dentro del alcance de cada tarea solicitada. Esta preferencia rige todos los chats del proyecto: usar temporales únicamente para pruebas y respaldos; no preparar implementaciones en copias intermedias para después trasladarlas al proyecto como flujo habitual. Preservar cambios locales y validar los archivos editados.
Si las restricciones de la sesión requieren permiso de escritura sobre esa ruta, solicitar la elevación de la herramienta necesaria para editar directamente; esta preferencia no elude el sandbox ni amplía el alcance de la tarea. No autoriza por sí sola acceso a producción, cambios de datos o permisos, despliegues ni otras acciones que requieran autorización específica.

## Procedimiento
1. Leer código, dependencias y contratos vigentes; preservar cambios locales del usuario.
2. Definir el cambio mínimo y comprobar tablas, campos, estatus, filtros y permisos. No restaurar módulos o cambios descartados por referencias del historial.
3. Reutilizar arquitectura y bibliotecas existentes; mantener lógica comercial y compatibilidad con consumidores del portal y clientes de escritorio comprobados.
4. Documentar decisiones y contratos no evidentes dentro del código afectado, conforme a la regla PHP.
5. Validar sintaxis con PHP 8.2 y comportamiento en el entorno autorizado. Separar pruebas ejecutadas, revisión estática y pendientes.
6. Entregar resumen, archivos exactos a copiar/reemplazar, comprobaciones e impactos proporcionales al cambio.

## Perfiles especializados
Leer la entrada y sus instrucciones cuando corresponda:
| Perfil | Alcance | Entrada |
| --- | --- | --- |
| architect | Arquitectura y cambios entre módulos | [.agents/skills/architect/SKILL.md](.agents/skills/architect/SKILL.md) |
| php | Implementación PHP 8.2 | [.agents/skills/php/SKILL.md](.agents/skills/php/SKILL.md) |
| php-api | Acciones AJAX, JSON y contratos HTTP | [.agents/skills/php-api/SKILL.md](.agents/skills/php-api/SKILL.md) |
| mysql | Consultas, esquema y rendimiento | [.agents/skills/mysql/SKILL.md](.agents/skills/mysql/SKILL.md) |
| ui-ux | Formularios, tablas y dashboards | [.agents/skills/ui-ux/SKILL.md](.agents/skills/ui-ux/SKILL.md) |
| echarts | Gráficas Apache ECharts | [.agents/skills/echarts/SKILL.md](.agents/skills/echarts/SKILL.md) |
| security | Sesiones, permisos y archivos | [.agents/skills/security/SKILL.md](.agents/skills/security/SKILL.md) |
| qa | Validación y regresiones | [.agents/skills/qa/SKILL.md](.agents/skills/qa/SKILL.md) |
| dalia | IA y documentos, cuando se solicite | [.agents/skills/dalia/SKILL.md](.agents/skills/dalia/SKILL.md) |
Los perfiles son instrucciones; no crean subagentes ni autorizan delegación automáticamente. Mantener las entradas breves en SKILL.md y el detalle en instructions.md.

## Entornos y datos sensibles
No conectarse a producción, incluso para SELECT o pruebas de conectividad, sin autorización explícita para la tarea. La carpeta XAMPP y las credenciales disponibles no acreditan un entorno de pruebas.
No copiar credenciales, tokens, datos personales, cotizaciones ni documentos comerciales completos a instrucciones o registros. Usar datos sintéticos o anonimizados en pruebas; verificar autorización antes de enviar documentos a servicios externos.
Estas instrucciones orientan el trabajo futuro; no certifican que la aplicación ya cumpla todas las reglas.

## Plantilla general de módulos LFM
Para módulos nuevos y actualizaciones de presentación, consultar la guía docs/plantilla-modulo/README.md y vista.php.example en la raíz real de lfm_admin. Aplicar la sección de plantilla general de .agents/rules/controlesforms.md. Conservar el alcance solicitado y los contratos del módulo.
