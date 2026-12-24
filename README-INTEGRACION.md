# Integración de Issue #8 e Issue #4

Copiar estos archivos respetando sus rutas dentro del proyecto Laravel.

## Ejecutar migración
```bash
php artisan migrate
```

## Issue #8
- Botón de descarga CSV en `/estadisticas` (UTF-8 con BOM, `posiciones_liga.csv`).
- Botón Imprimir acta en detalle de partido, con diseño `@media print`.
- Imprime fecha, sede, estado, equipos, marcador y firmas.

## Issue #4
- Añade tabla `estadisticas_partido` con una fila por jugador y partido.
- `/estadisticas` muestra tarjetas de líderes y Top 10 basado en partidos finalizados.
- Ranking y líderes se calculan desde datos persistidos y reflejan cambios al recargar.

## Importante: registro de estadísticas individuales
El proyecto original no tenía tabla ni formulario para capturar PTS/REB/AST por jugador. Esta entrega añade la tabla y la lectura de los datos, pero no incluye una pantalla CRUD para ingresar/modificar los registros. Hasta que se carguen registros en `estadisticas_partido`, el ranking muestra el mensaje vacío previsto por el issue. El acta también informa que no hay estadísticas individuales.

## Archivos incluidos
- `routes/web.php`
- `app/Http/Controllers/ControladorEstadistica.php`
- `app/Models/EstadisticaPartido.php`
- `database/migrations/2026_12_23_000400_crear_tabla_estadisticas_partido.php`
- `resources/views/estadisticas/tabla_general.blade.php`
- `resources/views/partidos/detalle.blade.php`
