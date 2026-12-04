<?php
/**
 * Cabecera del panel administrativo.
 *
 * Las páginas del panel definen $adminTitulo, $adminDescripcion y $adminPagina
 * antes de incluir este archivo.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/icons.php';

requerir_admin();

$adminTitulo = $adminTitulo ?? 'Panel administrativo';
$adminDescripcion = $adminDescripcion ?? 'Gestión de solicitudes y cotizaciones de NexRoute.';
$adminPagina = $adminPagina ?? 'index.php';
$adminUsuario = admin_usuario() ?? 'admin';
$adminIniciales = strtoupper(mb_substr($adminUsuario, 0, 2));

try {
    $pendientes = (int) db()->query('SELECT COUNT(*) FROM mensajes WHERE estado = "nuevo"')->fetchColumn();
} catch (Throwable $excepcion) {
    $pendientes = 0;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($adminTitulo) ?> · NexRoute</title>
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <a class="admin-sidebar__brand" href="<?= e(url('admin/index.php')) ?>">
            <span class="brand__mark" aria-hidden="true">
                <svg viewBox="0 0 44 44" fill="none">
                    <rect width="44" height="44" rx="13" fill="url(#adminBrand)"/>
                    <path d="M11 30V14l11 9 11-9v16" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="11" cy="14" r="3.2" fill="#f7b733"/>
                    <circle cx="33" cy="14" r="3.2" fill="#f7b733"/>
                    <defs>
                        <linearGradient id="adminBrand" x1="0" y1="0" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0c8f8f"/>
                            <stop offset="1" stop-color="#075a6b"/>
                        </linearGradient>
                    </defs>
                </svg>
            </span>
            <span>
                <strong>NexRoute</strong>
                <small>Panel interno</small>
            </span>
        </a>

        <span class="admin-sidebar__label">Operación</span>
        <nav class="admin-nav" aria-label="Navegación del panel">
            <a class="<?= $adminPagina === 'index.php' ? 'is-active' : '' ?>" href="<?= e(url('admin/index.php')) ?>">
                <?= icon('dashboard') ?> Resumen
            </a>
            <a class="<?= $adminPagina === 'mensajes.php' ? 'is-active' : '' ?>" href="<?= e(url('admin/mensajes.php')) ?>">
                <?= icon('message') ?> Mensajes
                <?php if ($pendientes > 0): ?><span class="admin-nav__count"><?= e((string) $pendientes) ?></span><?php endif; ?>
            </a>
            <a class="<?= $adminPagina === 'cotizaciones.php' ? 'is-active' : '' ?>" href="<?= e(url('admin/cotizaciones.php')) ?>">
                <?= icon('chart') ?> Cotizaciones
            </a>
        </nav>

        <span class="admin-sidebar__label">Sitio público</span>
        <nav class="admin-nav" aria-label="Accesos al sitio público">
            <a href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">
                <?= icon('external') ?> Ver el sitio
            </a>
            <a href="<?= e(url('cotizador.php')) ?>" target="_blank" rel="noopener">
                <?= icon('spark') ?> Cotizador
            </a>
            <a href="<?= e(url('contacto.php')) ?>" target="_blank" rel="noopener">
                <?= icon('mail') ?> Formulario público
            </a>
        </nav>

        <div class="admin-sidebar__footer">
            <div class="admin-user">
                <span class="admin-user__avatar"><?= e($adminIniciales) ?></span>
                <div>
                    <strong><?= e(ucfirst($adminUsuario)) ?></strong>
                    <small>Administrador</small>
                </div>
                <a class="admin-user__logout" href="<?= e(url('admin/logout.php')) ?>" aria-label="Cerrar sesión" title="Cerrar sesión">
                    <?= icon('logout') ?>
                </a>
            </div>
            <p class="admin-sidebar__note">
                Entorno de demostración. Cambia las credenciales y los datos de contacto antes de publicar en producción.
            </p>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar__left">
                <button class="admin-menu-toggle" id="admin-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Abrir menú del panel">
                    <?= icon('menu') ?>
                </button>
                <span class="admin-topbar__crumb">Panel / <strong><?= e($adminTitulo) ?></strong></span>
            </div>
            <div class="admin-topbar__actions">
                <a class="admin-topbar__link" href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">
                    <?= icon('external') ?> Ver sitio
                </a>
                <a class="admin-topbar__link" href="<?= e(url('admin/logout.php')) ?>">
                    <?= icon('logout') ?> Salir
                </a>
            </div>
        </header>

        <main class="admin-content">
            <?php $mensajesFlash = flashes(); ?>
            <?php if ($mensajesFlash): ?>
                <?php foreach ($mensajesFlash as $mensaje): ?>
                    <div class="admin-alert admin-alert--<?= $mensaje['tipo'] === 'error' ? 'error' : ($mensaje['tipo'] === 'success' ? 'success' : 'info') ?>" role="status">
                        <?= icon($mensaje['tipo'] === 'success' ? 'check-circle' : 'alert') ?>
                        <span><?= e($mensaje['mensaje']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
