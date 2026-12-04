<?php
/**
 * Resumen general del panel administrativo.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/icons.php';

requerir_admin();

$pdo = db();

$totalMensajes = (int) $pdo->query('SELECT COUNT(*) FROM mensajes')->fetchColumn();
$mensajesNuevos = (int) $pdo->query('SELECT COUNT(*) FROM mensajes WHERE estado = "nuevo"')->fetchColumn();
$totalCotizaciones = (int) $pdo->query('SELECT COUNT(*) FROM cotizaciones')->fetchColumn();
$cotizacionesHoy = (int) $pdo->query('SELECT COUNT(*) FROM cotizaciones WHERE substr(creado_en, 1, 10) = date("now", "localtime")')->fetchColumn();

$valorPromedio = (int) round((float) $pdo->query('SELECT COALESCE(AVG(precio), 0) FROM cotizaciones')->fetchColumn());
$valorTotal = (int) round((float) $pdo->query('SELECT COALESCE(SUM(precio), 0) FROM cotizaciones')->fetchColumn());

$ultimosMensajes = $pdo->query('SELECT * FROM mensajes ORDER BY creado_en DESC LIMIT 5')->fetchAll();
$ultimasCotizaciones = $pdo->query('SELECT * FROM cotizaciones ORDER BY creado_en DESC LIMIT 6')->fetchAll();

// Serie de los últimos siete días para el gráfico de actividad.
$desde = date('Y-m-d', strtotime('-6 days'));
$stmt = $pdo->prepare(
    'SELECT substr(creado_en, 1, 10) AS dia, COUNT(*) AS total
     FROM cotizaciones
     WHERE creado_en >= :desde
     GROUP BY dia'
);
$stmt->execute([':desde' => $desde . ' 00:00:00']);
$serie = [];
foreach ($stmt->fetchAll() as $fila) {
    $serie[$fila['dia']] = (int) $fila['total'];
}

$dias = [];
$maximo = 1;
for ($i = 6; $i >= 0; $i--) {
    $fecha = date('Y-m-d', strtotime('-' . $i . ' days'));
    $conteo = $serie[$fecha] ?? 0;
    $maximo = max($maximo, $conteo);
    $dias[] = [
        'fecha' => $fecha,
        'etiqueta' => date('D', strtotime($fecha)),
        'total' => $conteo,
    ];
}

$adminTitulo = 'Resumen';
$adminDescripcion = 'Vista general de la operación de NexRoute.';
$adminPagina = 'index.php';

require __DIR__ . '/_header.php';
?>

<div class="admin-heading">
    <div>
        <h1>Buenas, <?= e(ucfirst(admin_usuario() ?? 'admin')) ?> 👋</h1>
        <p>Este es el estado actual de las solicitudes y cotizaciones del sitio.</p>
    </div>
    <div class="admin-heading__actions">
        <a class="btn btn--outline btn--sm" href="<?= e(url('admin/mensajes.php')) ?>"><?= icon('message') ?> Ver mensajes</a>
        <a class="btn btn--primary btn--sm" href="<?= e(url('admin/cotizaciones.php')) ?>"><?= icon('chart') ?> Cotizaciones</a>
    </div>
</div>

<div class="admin-grid">
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('message') ?></span>
        <div>
            <small>Mensajes</small>
            <strong><?= e((string) $totalMensajes) ?></strong>
            <span><?= e((string) $mensajesNuevos) ?> sin leer</span>
        </div>
    </article>
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('spark') ?></span>
        <div>
            <small>Cotizaciones</small>
            <strong><?= e((string) $totalCotizaciones) ?></strong>
            <span><?= e((string) $cotizacionesHoy) ?> registradas hoy</span>
        </div>
    </article>
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('chart') ?></span>
        <div>
            <small>Ticket promedio</small>
            <strong style="font-size:1.15rem;"><?= e(formato_cop($valorPromedio)) ?></strong>
            <span>Valor estimado por envío</span>
        </div>
    </article>
    <article class="admin-stat">
        <span class="admin-stat__icon"><?= icon('box') ?></span>
        <div>
            <small>Valor cotizado</small>
            <strong style="font-size:1.15rem;"><?= e(formato_cop($valorTotal)) ?></strong>
            <span>Acumulado histórico</span>
        </div>
    </article>
</div>

<div class="admin-layout">
    <div>
        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Actividad de cotizaciones</h2>
                    <p>Últimos siete días</p>
                </div>
                <a href="<?= e(url('admin/cotizaciones.php')) ?>">Ver todo <?= icon('arrow-right') ?></a>
            </div>
            <div class="panel__body">
                <div class="admin-chart" role="img" aria-label="Cotizaciones registradas en los últimos siete días">
                    <?php foreach ($dias as $dia): ?>
                        <?php $altura = $dia['total'] > 0 ? max(6, (int) round(($dia['total'] / $maximo) * 100)) : 3; ?>
                        <div class="admin-chart__bar">
                            <em><?= e((string) $dia['total']) ?></em>
                            <span style="height: <?= e((string) $altura) ?>%;"></span>
                            <small><?= e($dia['etiqueta']) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Últimas cotizaciones</h2>
                    <p>Generadas desde el cotizador público</p>
                </div>
                <a href="<?= e(url('admin/cotizaciones.php')) ?>">Ver historial <?= icon('arrow-right') ?></a>
            </div>
            <?php if ($ultimasCotizaciones): ?>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Ruta</th>
                                <th>Modalidad</th>
                                <th>Peso</th>
                                <th>Valor</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ultimasCotizaciones as $cotizacion): ?>
                                <tr>
                                    <td><strong><?= e($cotizacion['origen']) ?> → <?= e($cotizacion['destino']) ?></strong></td>
                                    <td><?= e(nombre_modalidad($cotizacion['modalidad'])) ?></td>
                                    <td><?= e(rtrim(rtrim(number_format((float) $cotizacion['peso'], 1, ',', '.'), '0'), ',')) ?> kg</td>
                                    <td><strong><?= e(formato_cop((float) $cotizacion['precio'])) ?></strong></td>
                                    <td><?= e(formato_fecha($cotizacion['creado_en'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-empty">
                    <?= icon('chart') ?>
                    <strong>Aún no hay cotizaciones</strong>
                    <p>Cuando un visitante use el cotizador, los registros aparecerán aquí.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <div>
        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Mensajes recientes</h2>
                    <p>Formulario de contacto</p>
                </div>
                <a href="<?= e(url('admin/mensajes.php')) ?>">Ver todos <?= icon('arrow-right') ?></a>
            </div>
            <?php if ($ultimosMensajes): ?>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <tbody>
                            <?php foreach ($ultimosMensajes as $mensaje): ?>
                                <tr>
                                    <td class="cell-main">
                                        <strong><?= e($mensaje['nombre']) ?></strong>
                                        <span><?= e($mensaje['asunto']) ?></span>
                                    </td>
                                    <td style="text-align:right; white-space:nowrap;">
                                        <span class="badge <?= e(clase_estado($mensaje['estado'])) ?>"><?= e(ucfirst($mensaje['estado'])) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="panel__body" style="padding-top:16px;">
                    <a class="btn btn--outline btn--sm btn--block" href="<?= e(url('admin/mensajes.php')) ?>">Gestionar mensajes <?= icon('arrow-right') ?></a>
                </div>
            <?php else: ?>
                <div class="admin-empty">
                    <?= icon('message') ?>
                    <strong>Bandeja vacía</strong>
                    <p>Los mensajes del formulario público aparecerán aquí.</p>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Accesos rápidos</h2>
                    <p>Atajos de operación</p>
                </div>
            </div>
            <div class="panel__body">
                <div class="admin-quick">
                    <a href="<?= e(url('admin/mensajes.php?estado=nuevo')) ?>"><?= icon('message') ?> Revisar mensajes nuevos</a>
                    <a href="<?= e(url('admin/cotizaciones.php')) ?>"><?= icon('chart') ?> Consultar cotizaciones</a>
                    <a href="<?= e(url('cotizador.php')) ?>" target="_blank" rel="noopener"><?= icon('spark') ?> Probar el cotizador</a>
                    <a href="<?= e(url('contacto.php')) ?>" target="_blank" rel="noopener"><?= icon('mail') ?> Probar el formulario</a>
                    <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Abrir el sitio público</a>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel__head">
                <div>
                    <h2>Datos del administrador</h2>
                    <p>Sesión actual</p>
                </div>
            </div>
            <div class="panel__body" style="font-size:.82rem; line-height:1.7; color:var(--slate-600);">
                <p><strong style="color:var(--navy-900);">Usuario:</strong> <?= e(admin_usuario() ?? 'admin') ?></p>
                <p><strong style="color:var(--navy-900);">Rol:</strong> Administrador</p>
                <p><strong style="color:var(--navy-900);">Última conexión:</strong> <?= e(date('d/m/Y · H:i')) ?></p>
                <p style="margin-top:8px; font-size:.74rem; color:var(--slate-500);">Recuerda cambiar la contraseña de demostración antes de publicar el sitio.</p>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
