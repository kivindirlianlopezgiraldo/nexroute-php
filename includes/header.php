<?php
/**
 * Cabecera común del sitio público.
 *
 * Las páginas pueden definir $titulo, $descripcion y $pagina antes de incluir
 * este archivo para personalizar el título, la meta descripción y el menú.
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/icons.php';

$titulo = $titulo ?? 'NexRoute Multi-Modal · Logística inteligente';
$descripcion = $descripcion ?? SITE['descripcion'];
$pagina = $pagina ?? basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$bodyClass = $bodyClass ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($descripcion) ?>">
    <meta name="theme-color" content="#071c2c">
    <title><?= e($titulo) ?></title>
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#contenido">Saltar al contenido principal</a>

<div class="topbar">
    <div class="container topbar__inner">
        <p class="topbar__item"><?= icon('pin') ?> Quibdó, Chocó · Cobertura nacional</p>
        <div class="topbar__links">
            <a href="tel:<?= e(str_replace(' ', '', SITE['telefono'])) ?>"><?= icon('phone') ?> <?= e(SITE['telefono']) ?></a>
            <a href="mailto:<?= e(SITE['correo']) ?>"><?= icon('mail') ?> <?= e(SITE['correo']) ?></a>
        </div>
    </div>
</div>

<header class="site-header" id="site-header">
    <div class="container header__inner">
        <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="NexRoute Multi-Modal, ir al inicio">
            <span class="brand__mark" aria-hidden="true">
                <svg viewBox="0 0 44 44" fill="none">
                    <rect width="44" height="44" rx="13" fill="url(#brandGradient)"/>
                    <path d="M11 30V14l11 9 11-9v16" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="11" cy="14" r="3.2" fill="#f7b733"/>
                    <circle cx="33" cy="14" r="3.2" fill="#f7b733"/>
                    <defs>
                        <linearGradient id="brandGradient" x1="0" y1="0" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0c8f8f"/>
                            <stop offset="1" stop-color="#075a6b"/>
                        </linearGradient>
                    </defs>
                </svg>
            </span>
            <span class="brand__text">
                <strong>NexRoute</strong>
                <small>Multi-Modal</small>
            </span>
        </a>

        <nav class="nav" id="nav" aria-label="Navegación principal">
            <ul class="nav__list">
                <?php foreach (NAVEGACION as $archivo => $etiqueta): ?>
                    <li>
                        <a class="nav__link<?= $pagina === $archivo ? ' is-active' : '' ?>"
                           href="<?= e(url($archivo)) ?>"
                           <?= $pagina === $archivo ? 'aria-current="page"' : '' ?>>
                            <?= e($etiqueta) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="nav__mobile-actions">
                <a class="btn btn--primary btn--block" href="<?= e(url('cotizador.php')) ?>">Cotizar envío <?= icon('arrow-right') ?></a>
                <a class="nav__mobile-contact" href="tel:<?= e(str_replace(' ', '', SITE['telefono'])) ?>"><?= icon('phone') ?> <?= e(SITE['telefono']) ?></a>
            </div>
        </nav>

        <div class="header__actions">
            <a class="header__phone" href="tel:<?= e(str_replace(' ', '', SITE['telefono'])) ?>">
                <?= icon('phone') ?>
                <span><small>Llámanos</small><?= e(SITE['telefono']) ?></span>
            </a>
            <a class="btn btn--primary header__cta" href="<?= e(url('cotizador.php')) ?>">
                Cotizar envío <?= icon('arrow-right') ?>
            </a>
            <button class="nav-toggle" type="button" aria-controls="nav" aria-expanded="false" aria-label="Abrir menú">
                <span class="nav-toggle__open"><?= icon('menu') ?></span>
                <span class="nav-toggle__close"><?= icon('close') ?></span>
            </button>
        </div>
    </div>
</header>

<main id="contenido">
    <?php $mensajesFlash = flashes(); ?>
    <?php if ($mensajesFlash): ?>
        <div class="container flash-stack" role="status" aria-live="polite">
            <?php foreach ($mensajesFlash as $mensaje): ?>
                <div class="flash flash--<?= e($mensaje['tipo']) ?>">
                    <?= icon($mensaje['tipo'] === 'success' ? 'check-circle' : 'alert') ?>
                    <span><?= e($mensaje['mensaje']) ?></span>
                    <button class="flash__close" type="button" aria-label="Cerrar mensaje"><?= icon('close') ?></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
