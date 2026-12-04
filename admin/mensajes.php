<?php
/**
 * Gestión de mensajes del formulario de contacto.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/icons.php';

requerir_admin();

$pdo = db();

// ---------------------------------------------------------------------------
// Acciones (marcar como leído, marcar como nuevo, eliminar)
// ---------------------------------------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = (string) ($_POST['accion'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if (!csrf_valido((string) ($_POST['csrf'] ?? ''))) {
        flash('error', 'La sesión expiró. Intenta de nuevo.');
        redirigir('admin/mensajes.php');
    }

    if ($id <= 0) {
        flash('error', 'El mensaje indicado no es válido.');
        redirigir('admin/mensajes.php');
    }

    try {
        if ($accion === 'leido') {
            $stmt = $pdo->prepare('UPDATE mensajes SET estado = "leido" WHERE id = :id');
            $stmt->execute([':id' => $id]);
            flash('success', 'Mensaje marcado como leído.');
        } elseif ($accion === 'nuevo') {
            $stmt = $pdo->prepare('UPDATE mensajes SET estado = "nuevo" WHERE id = :id');
            $stmt->execute([':id' => $id]);
            flash('success', 'Mensaje marcado como nuevo.');
        } elseif ($accion === 'eliminar') {
            $stmt = $pdo->prepare('DELETE FROM mensajes WHERE id = :id');
            $stmt->execute([':id' => $id]);
            flash('success', 'Mensaje eliminado.');
        } else {
            flash('error', 'Acción no reconocida.');
        }
    } catch (Throwable $excepcion) {
        error_log('Error al actualizar mensaje: ' . $excepcion->getMessage());
        flash('error', 'No fue posible actualizar el mensaje.');
    }

    redirigir('admin/mensajes.php');
}

// ---------------------------------------------------------------------------
// Detalle de un mensaje
// ---------------------------------------------------------------------------

$ver = (int) ($_GET['ver'] ?? 0);
$mensajeDetalle = null;

if ($ver > 0) {
    $stmt = $pdo->prepare('SELECT * FROM mensajes WHERE id = :id');
    $stmt->execute([':id' => $ver]);
    $mensajeDetalle = $stmt->fetch() ?: null;

    if ($mensajeDetalle && $mensajeDetalle['estado'] === 'nuevo') {
        $pdo->prepare('UPDATE mensajes SET estado = "leido" WHERE id = :id')->execute([':id' => $ver]);
        $mensajeDetalle['estado'] = 'leido';
    }
}

// ---------------------------------------------------------------------------
// Listado con filtros y paginación
// ---------------------------------------------------------------------------

$estado = (string) ($_GET['estado'] ?? 'todos');
if (!in_array($estado, ['todos', 'nuevo', 'leido'], true)) {
    $estado = 'todos';
}

$busqueda = trim((string) ($_GET['q'] ?? ''));

$condiciones = [];
$parametros = [];

if ($estado !== 'todos') {
    $condiciones[] = 'estado = :estado';
    $parametros[':estado'] = $estado;
}

if ($busqueda !== '') {
    $condiciones[] = '(nombre LIKE :busqueda OR email LIKE :busqueda OR asunto LIKE :busqueda OR mensaje LIKE :busqueda)';
    $parametros[':busqueda'] = '%' . $busqueda . '%';
}

$where = $condiciones ? ' WHERE ' . implode(' AND ', $condiciones) : '';

$totalStmt = $pdo->prepare('SELECT COUNT(*) FROM mensajes' . $where);
$totalStmt->execute($parametros);
$total = (int) $totalStmt->fetchColumn();

$porPagina = 10;
$paginas = max(1, (int) ceil($total / $porPagina));
$paginaActual = max(1, min($paginas, (int) ($_GET['pagina'] ?? 1)));
$offset = ($paginaActual - 1) * $porPagina;

$listaStmt = $pdo->prepare('SELECT * FROM mensajes' . $where . ' ORDER BY creado_en DESC LIMIT :limite OFFSET :offset');
foreach ($parametros as $clave => $valor) {
    $listaStmt->bindValue($clave, $valor);
}
$listaStmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
$listaStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listaStmt->execute();
$mensajes = $listaStmt->fetchAll();

$conteoNuevos = (int) $pdo->query('SELECT COUNT(*) FROM mensajes WHERE estado = "nuevo"')->fetchColumn();

$adminTitulo = 'Mensajes';
$adminDescripcion = 'Mensajes recibidos desde el formulario de contacto.';
$adminPagina = 'mensajes.php';

require __DIR__ . '/_header.php';
?>

<?php if ($mensajeDetalle): ?>
    <div class="admin-heading">
        <div>
            <p style="margin-bottom:8px;"><a class="link-arrow" href="<?= e(url('admin/mensajes.php')) ?>" style="font-size:.78rem;"><?= icon('arrow-right') ?> Volver a la bandeja</a></p>
            <h1>Detalle del mensaje</h1>
            <p>Solicitud recibida desde el formulario público.</p>
        </div>
        <div class="admin-heading__actions">
            <span class="badge <?= e(clase_estado($mensajeDetalle['estado'])) ?>"><?= e(ucfirst($mensajeDetalle['estado'])) ?></span>
        </div>
    </div>

    <div class="panel" style="max-width:900px;">
        <div class="message-detail__head">
            <div>
                <h2><?= e($mensajeDetalle['asunto']) ?></h2>
                <div class="message-detail__meta">
                    <span><?= icon('user') ?> <?= e($mensajeDetalle['nombre']) ?></span>
                    <span><?= icon('mail') ?> <a href="mailto:<?= e($mensajeDetalle['email']) ?>"><?= e($mensajeDetalle['email']) ?></a></span>
                    <?php if (!empty($mensajeDetalle['telefono'])): ?>
                        <span><?= icon('phone') ?> <?= e($mensajeDetalle['telefono']) ?></span>
                    <?php endif; ?>
                    <span><?= icon('calendar') ?> <?= e(formato_fecha($mensajeDetalle['creado_en'])) ?></span>
                </div>
            </div>
        </div>
        <div class="message-detail__body"><?= e($mensajeDetalle['mensaje']) ?></div>
        <div class="message-detail__actions">
            <a class="btn btn--primary btn--sm" href="mailto:<?= e($mensajeDetalle['email']) ?>?subject=<?= e(rawurlencode('Respuesta de NexRoute: ' . $mensajeDetalle['asunto'])) ?>">
                <?= icon('mail') ?> Responder por correo
            </a>
            <?php if (!empty($mensajeDetalle['telefono'])): ?>
                <a class="btn btn--outline btn--sm" href="tel:<?= e(str_replace(' ', '', $mensajeDetalle['telefono'])) ?>">
                    <?= icon('phone') ?> Llamar
                </a>
            <?php endif; ?>
            <form method="post" action="<?= e(url('admin/mensajes.php')) ?>" style="display:inline;">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e((string) $mensajeDetalle['id']) ?>">
                <input type="hidden" name="accion" value="<?= $mensajeDetalle['estado'] === 'nuevo' ? 'leido' : 'nuevo' ?>">
                <button class="btn btn--outline btn--sm" type="submit">
                    <?= icon('eye') ?> Marcar como <?= $mensajeDetalle['estado'] === 'nuevo' ? 'leído' : 'nuevo' ?>
                </button>
            </form>
            <form method="post" action="<?= e(url('admin/mensajes.php')) ?>" style="display:inline;" onsubmit="return confirm('¿Eliminar este mensaje de forma permanente?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e((string) $mensajeDetalle['id']) ?>">
                <input type="hidden" name="accion" value="eliminar">
                <button class="btn btn--outline btn--sm" type="submit" style="color:var(--danger); border-color:#f0c6c0;">
                    <?= icon('trash') ?> Eliminar
                </button>
            </form>
        </div>
    </div>

<?php else: ?>
    <div class="admin-heading">
        <div>
            <h1>Mensajes</h1>
            <p><?= e((string) $total) ?> mensaje<?= $total === 1 ? '' : 's' ?> en total · <?= e((string) $conteoNuevos) ?> sin leer.</p>
        </div>
        <div class="admin-heading__actions">
            <a class="btn btn--outline btn--sm" href="<?= e(url('contacto.php')) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Abrir formulario</a>
        </div>
    </div>

    <div class="panel">
        <form class="admin-filters" method="get" action="<?= e(url('admin/mensajes.php')) ?>">
            <div class="field">
                <label for="q">Buscar</label>
                <input class="input" type="search" id="q" name="q" value="<?= e($busqueda) ?>" placeholder="Nombre, correo o asunto">
            </div>
            <div class="field">
                <label for="estado">Estado</label>
                <select class="select" id="estado" name="estado">
                    <option value="todos" <?= $estado === 'todos' ? 'selected' : '' ?>>Todos</option>
                    <option value="nuevo" <?= $estado === 'nuevo' ? 'selected' : '' ?>>Nuevos</option>
                    <option value="leido" <?= $estado === 'leido' ? 'selected' : '' ?>>Leídos</option>
                </select>
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('search') ?> Filtrar</button>
            <?php if ($busqueda !== '' || $estado !== 'todos'): ?>
                <a class="btn btn--outline" href="<?= e(url('admin/mensajes.php')) ?>">Limpiar</a>
            <?php endif; ?>
        </form>

        <?php if ($mensajes): ?>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Remitente</th>
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mensajes as $mensaje): ?>
                            <tr>
                                <td class="cell-main">
                                    <strong><?= e($mensaje['nombre']) ?></strong>
                                    <span><?= e($mensaje['email']) ?></span>
                                </td>
                                <td class="cell-main">
                                    <strong style="font-weight:600;"><?= e($mensaje['asunto']) ?></strong>
                                    <span><?= e(mb_strimwidth($mensaje['mensaje'], 0, 70, '…')) ?></span>
                                </td>
                                <td><span class="badge <?= e(clase_estado($mensaje['estado'])) ?>"><?= e(ucfirst($mensaje['estado'])) ?></span></td>
                                <td style="white-space:nowrap;"><?= e(formato_fecha($mensaje['creado_en'])) ?></td>
                                <td class="cell-actions">
                                    <a class="admin-icon-btn" href="<?= e(url('admin/mensajes.php?ver=' . $mensaje['id'])) ?>" title="Ver mensaje" aria-label="Ver mensaje">
                                        <?= icon('eye') ?>
                                    </a>
                                    <form method="post" action="<?= e(url('admin/mensajes.php')) ?>" style="display:inline;" onsubmit="return confirm('¿Eliminar este mensaje?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e((string) $mensaje['id']) ?>">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <button class="admin-icon-btn admin-icon-btn--danger" type="submit" title="Eliminar" aria-label="Eliminar mensaje">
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
                        $queryBase['pagina'] = $previa;
                        $urlPrevia = url('admin/mensajes.php?' . http_build_query($queryBase));
                        $queryBase['pagina'] = $siguiente;
                        $urlSiguiente = url('admin/mensajes.php?' . http_build_query($queryBase));
                        ?>
                        <a class="btn btn--outline btn--sm<?= $paginaActual <= 1 ? ' is-disabled' : '' ?>" href="<?= $paginaActual <= 1 ? '#' : e($urlPrevia) ?>" style="<?= $paginaActual <= 1 ? 'pointer-events:none; opacity:.5;' : '' ?>">Anterior</a>
                        <a class="btn btn--outline btn--sm<?= $paginaActual >= $paginas ? ' is-disabled' : '' ?>" href="<?= $paginaActual >= $paginas ? '#' : e($urlSiguiente) ?>" style="<?= $paginaActual >= $paginas ? 'pointer-events:none; opacity:.5;' : '' ?>">Siguiente</a>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="admin-empty">
                <?= icon('message') ?>
                <strong>No hay mensajes con esos filtros</strong>
                <p>Prueba con otro estado o limpia la búsqueda para ver todos los mensajes.</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/_footer.php'; ?>
