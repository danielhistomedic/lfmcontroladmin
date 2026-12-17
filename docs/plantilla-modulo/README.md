# Plantilla de módulos LFM Control

Copiar [vista.php.example](vista.php.example) a `Views/<Modulo>/<vista>.php`. El controlador autorizado entrega los metadatos habituales, `page_title` como texto, `page_breadcrumb` opcional y `page_functions_js` con el nombre del script o una cadena vacía. La plantilla usa la cabecera, el menú, la carga inicial y los pies de LFM. El segundo pie carga el script del módulo. Evitar cargarlo dos veces.

Para actualizar una vista, rodear sus controles con el marco del ejemplo. Conservar clases funcionales, identificadores, permisos, validaciones, rutas, eventos y exportaciones. Cargar [lfm-modulo.css](../../Assets/app/css/lfm-modulo.css) entre ambas cabeceras y después los estilos propios acotados al módulo.

## Composición

La barra azul marino de 58 px enlaza a Inicio. La ruta y el contenido comparten un marco de 1360 px con márgenes adaptables. La introducción contiene un h1 y admite una fecha de corte real. El contenido separa los paneles 12 px. Cada panel tiene borde, sombra y radio de 10 px. El tema oscuro se activa con html.dark.

Usar `.nav.nav-tabs.lfm-tabs` para vistas alternas con estado accesible, `.lfm-kpis` con paneles para indicadores reales y `.lfm-secundario` para aclaraciones. Dentro de `.lfm-modulo` usar MS Reference Sans Serif con Arial y sans-serif como alternativas locales. Mantener controles y botones según las [reglas LFM](../../.agents/rules/controlesforms.md). En [DataTables](../../.agents/rules/datatables.md) mantener un solo panel. Dentro de .lfm-modulo la cantidad, las acciones autorizadas, la búsqueda y la paginación comparten la barra superior adaptable. El conteo queda debajo. La escala de la plantilla es de 11 px para etiquetas, 12 px para contenido y controles 14 px para títulos y 18 px para cifras de [tarjetas KPI](../../.agents/rules/controlesforms.md#tarjetas-kpi).

## Patrón de informe general

La referencia /informes/general separa periodo, resultados y gráfica mensual. En LFM, insertar el siguiente panel antes de resultadosModulo solo si el controlador admite estas fechas por GET en la misma ruta. Adaptar nombres y método al contrato real. Añadir accesos de periodo y restablecimiento cuando el controlador los admita.

```php
<section class="lfm-panel" aria-labelledby="tituloPeriodo">
    <h2 id="tituloPeriodo">Periodo</h2>
    <form class="lfm-filtros mb-0" method="get">
        <div>
            <label for="desde">Desde</label>
            <input class="form-control" type="date" id="desde" name="desde" value="<?= $escLfm($data['desde'] ?? '') ?>" required>
        </div>
        <div>
            <label for="hasta">Hasta</label>
            <input class="form-control" type="date" id="hasta" name="hasta" value="<?= $escLfm($data['hasta'] ?? '') ?>" required>
        </div>
        <button class="btn lfm-btn-action lfm-btn-action--primary" type="submit">Consultar</button>
    </form>
</section>
```

Para consultas dinámicas, mantener el aviso de error fuera del fragmento reemplazable. Indicar carga con aria-busy y un mensaje de estado, restaurándolo al terminar. Separar vacío y error. Si la gráfica admite fechas independientes, colocar su panel después de resultadosModulo con identificadores propios y actualizar únicamente su contenido. Aplicar la [regla de gráficas](../../.agents/rules/echarts.md).

Comprobar teclado, foco, contraste, móvil y escritorio en ambos temas, incluidos menú lateral y cabecera fija. Probar con datos sintéticos y validar la vista con PHP 8.2.