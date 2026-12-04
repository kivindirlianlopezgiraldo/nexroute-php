<?php
/**
 * Historial de cotizaciones generadas desde el componente frontend.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/icons.php';

requerir_admin();

$pdo = db();

// ---------------------------------------------------------------------------
// Eliminar una cotización
// ---------------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = (string) ($_POST['accion'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if (!csrf_valido((string) ($_POST['csrf'] ?? ''))) {
        flash('error', 'La sesión expiró. Intenta de nuevo.');
        redirigir('admin/cotizaciones.php');
    }

    if ($accion === 'eliminar' && $id > 0) {
        try {
            $pdo->prepare('DELETE FROM cotizaciones WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Cotización eliminada del historial.');
        } catch (Throwable $excepcion) {
            error_log('Error al eliminar cotización: ' . $excepcion->getMessage());
            flash('error', 'No fue posible eliminar la cotización.');
        }
    }

    redirigir('admin/cotizaciones.php');
}

// ---------------------------------------------------------------------------
// Filtros
// ---------------------------------------------------------------------------

$modalidad = (string) ($_GET['modalidad'] ?? '');
if ($modalidad !== '' && !isset(MODALIDADES[$modalidad])) {
    $modalidad = '';
}

$busqueda = trim((string) ($_GET['q'] ?? ''));
$desde = trim((string) ($_GET['desde'] ?? ''));

$condiciones = [];
$parametros = [];

if ($modalidad !== '') {
    $condiciones[] = 'modalidad = :modalidad';
    $parametros[':modalidad'] = $modalidad;
}

if ($busqueda !== '') {
    $condiciones[] = '(origen LIKE :busqueda OR destino LIKE :busqueda)';
    $parametros[':busqueda'] = '%' . $busqueda . '%';
}

if ($desde !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde)) {
    $condiciones[] = 'creado_en >= :desde';
    $parametros[':desde'] = $desde . ' 00:00:00';
}

$where = $condiciones ? ' WHERE ' . implode(' AND ', $condiciones) : '';

// Exportación CSV del resultado filtrado (sin paginar).
if (($_GET['export'] ?? '') === 'csv') {
    $stmt = $pdo->prepare('SELECT * FROM cotizaciones' . $where . ' ORDER BY creado_en DESC');
    $stmt->execute($parametros);
    $filas = $stmt->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="cotizaciones-nexroute-' . date('Ymd-His') . '.csv"');

    $salida = fopen('php://output', 'wb');
    fwrite($salida, "\xEF\xBB\xBF");
    fputcsv($salida, ['ID', 'Origen', 'Destino', 'Modalidad', 'Peso (kg)', 'Precio (COP)', 'Días', 'Fecha'], ';', '"', '\\');
    foreach ($filas as $fila) {
        fputcsv($salida, [
            $fila['id'],
            $fila['origen'],
            $fila['destino'],
            nombre_modalidad($fila['modalidad']),
            $fila['peso'],
            $fila['precio'],
            $fila['dias'],
            $fila['creado_en'],
        ], ';', '"', '\\');
    }
    fclose($salida);
    exit;
}

$totalStmt = $pdo->prepare('SELECT COUNT(*) FROM cotizaciones' . $where);
$totalStmt->execute($parametros);
$total = (int) $totalStmt->fetchColumn();

$resumenStmt = $pdo->prepare('SELECT COALESCE(AVG(precio), 0) AS promedio, COALESCE(SUM(precio), 0) AS suma FROM cotizaciones' . $where);
$resumenStmt->execute($parametros);
$resumen = $resumenStmt->fetch() ?: ['promedio' => 0, 'suma' => 0];

$porPagina = 12;
$paginas = max(1, (int) ceil($total / $porPagina));
$paginaActual = max(1, min($paginas, (int) ($_GET['pagina'] ?? 1)));
$offset = ($paginaActual - 1) * $porPagina;

$listaStmt = $pdo->prepare('SELECT * FROM cotizaciones' . $where . ' ORDER BY creado_en DESC LIMIT :limite OFFSET :offset');
foreach ($parametros as $clave => $valor) {
    $listaStmt->bindValue($clave, $valor);
}
$listaStmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
$listaStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listaStmt->execute();
$cotizaciones = $listaStmt->fetchAll();

$adminTitulo = 'Cotizaciones';
$adminDescripcion = 'Historial de cotizaciones generadas en el sitio.';
$adminPagina = 'cotizaciones.php';

require __DIR__ . '/_header.php';
?>

<div class="admin-heading">
    <div>
        <h1>Cotizaciones</h1>
        <p><?= e((string) $total) ?> registro<?= $total === 1 ? '' : 's' ?> · valor cotizado <?= e(formato_cop((float) $resumen['suma'])) ?>.</p>
    </div>
    <div class="admin-heading__actions">
        <?php
        $queryExport = $_GET;
        $queryExport['export'] = 'csv';
        unset($queryExport['pagina']);
        ?>
        <a class="btn btn--outline btn--sm" href="<?= e(url('admin/cotizaciones.php?' . http_build_query($queryExport))) ?>">
            <?= icon('external') ?> Exportar CSV
        </a>
        <a class="btn btn--primary btn--sm" href="<?= e(url('cotizador.php')) ?>" target="_blank" rel="noopener">
            <?= icon('spark') ?> Probar cotizador
        </a>
    </div>
</div>

<div class="admin-grid" style="margin-bottom:18px;">
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('chart') ?></span>
        <div>
            <small>Registros</small>
            <strong><?= e((string) $total) ?></strong>
            <span>Con los filtros actuales</span>
        </div>
    </article>
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('spark') ?></span>
        <div>
            <small>Ticket promedio</small>
            <strong style="font-size:1.15rem;"><?= e(formato_cop((float) $resumen['promedio'])) ?></strong>
            <span>Valor estimado</span>
        </div>
    </article>
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('box') ?></span>
        <div>
            <small>Valor total</small>
            <strong style="font-size:1.15rem;"><?= e(formato_cop((float) $resumen['suma'])) ?></strong>
            <span>Suma de cotizaciones</span>
        </div>
    </article>
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('route') ?></span>
        <div>
            <small>Modalidad</small>
            <strong style="font-size:1.05rem;"><?= e($modalidad !== '' ? nombre_modalidad($modalidad) : 'Todas') ?></strong>
            <span>Filtro de transporte</span>
        </div>
    </article>
</div>

<div class="panel">
    <form class="admin-filters" method="get" action="<?= e(url('admin/cotizaciones.php')) ?>">
        <div class="field">
            <label for="q">Origen o destino</label>
            <input class="input" type="search" id="q" name="q" value="<?= e($busqueda) ?>" placeholder="Ej.: Quibdó o Bogotá">
        </div>
        <div class="field">
            <label for="modalidad">Modalidad</label>
            <select class="select" id="modalidad" name="modalidad">
                <option value="">Todas</option>
                <?php foreach (MODALIDADES as $clave => $dato): ?>
                    <option value="<?= e($clave) ?>" <?= $modalidad === $clave ? 'selected' : '' ?>><?= e($dato['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="desde">Desde</label>
            <input class="input" type="date" id="desde" name="desde" value="<?= e($desde) ?>">
        </div>
        <button class="btn btn--primary" type="submit"><?= icon('search') ?> Filtrar</button>
        <?php if ($busqueda !== '' || $modalidad !== '' || $desde !== ''): ?>
            <a class="btn btn--outline" href="<?= e(url('admin/cotizaciones.php')) ?>">Limpiar</a>
        <?php endif; ?>
    </form>

    <?php if ($cotizaciones): ?>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ruta</th>
                        <th>Modalidad</th>
                        <th>Peso</th>
                        <th>Valor estimado</th>
                        <th>Tránsito</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cotizaciones as $cotizacion): ?>
                        <tr>
                            <td style="color:var(--slate-400); font-size:.72rem;">#<?= e((string) $cotizacion['id']) ?></td>
                            <td><strong><?= e($cotizacion['origen']) ?> → <?= e($cotizacion['destino']) ?></strong></td>
                            <td><?= e(nombre_modalidad($cotizacion['modalidad'])) ?></td>
                            <td><?= e(rtrim(rtrim(number_format((float) $cotizacion['peso'], 1, ',', '.'), '0'), ',')) ?> kg</td>
                            <td><strong><?= e(formato_cop((float) $cotizacion['precio'])) ?></strong></td>
                            <td><?= e($cotizacion['dias']) ?></td>
                            <td style="white-space:nowrap;"><?= e(formato_fecha($cotizacion['creado_en'])) ?></td>
                            <td class="cell-actions">
                                <form method="post" action="<?= e(url('admin/cotizaciones.php')) ?>" style="display:inline;" onsubmit="return confirm('¿Eliminar esta cotización del historial?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= e((string) $cotizacion['id']) ?>">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <button class="admin-icon-btn admin-icon-btn--danger" type="submit" title="Eliminar" aria-label="Eliminar cotización">
                                        <?= icon('trash') ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($paginas > 1): ?>
            <div class="panel__body" style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                <span style="font-size:.76rem; color:var(--slate-500);">Página <?= e((string) $paginaActual) ?> de <?= e((string) $paginas) ?></span>
                <div style="display:flex; gap:8px;">
                    <?php
                    $previa = max(1, $paginaActual - 1);
                    $siguiente = min($paginas, $paginaActual + 1);
                    $queryBase = $_GET;
                    unset($queryBase['export']);
                    $queryBase['pagina'] = $previa;
                    $urlPrevia = url('admin/cotizaciones.php?' . http_build_query($queryBase));
                    $queryBase['pagina'] = $siguiente;
                    $urlSiguiente = url('admin/cotizaciones.php?' . http_build_query($queryBase));
                    ?>
                    <a class="btn btn--outline btn--sm" href="<?= $paginaActual <= 1 ? '#' : e($urlPrevia) ?>" style="<?= $paginaActual <= 1 ? 'pointer-events:none; opacity:.5;' : '' ?>">Anterior</a>
                    <a class="btn btn--outline btn--sm" href="<?= $paginaActual >= $paginas ? '#' : e($urlSiguiente) ?>" style="<?= $paginaActual >= $paginas ? 'pointer-events:none; opacity:.5;' : '' ?>">Siguiente</a>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="admin-empty">
            <?= icon('chart') ?>
            <strong>Sin cotizaciones para mostrar</strong>
            <p>Prueba con otros filtros o genera una cotización desde el sitio público.</p>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
