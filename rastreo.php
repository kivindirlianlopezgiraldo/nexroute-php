<?php
/**
 * Página de rastreo de envíos.
 *
 * Consulta las guías de demostración y presenta el estado y la línea de tiempo
 * de cada envío.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'Rastreo de envíos · NexRoute';
$descripcion = 'Consulta el estado de tu envío con el número de guía y revisa cada etapa del recorrido.';
$pagina = 'rastreo.php';

$codigo = strtoupper(trim((string) ($_GET['codigo'] ?? '')));
$envio = $codigo !== '' ? buscar_envio($codigo) : null;
$buscado = $codigo !== '';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="<?= e(url('index.php')) ?>">Inicio</a>
                <?= icon('chevron-right') ?>
                <span>Rastreo</span>
            </nav>
            <h1>¿Dónde está tu envío?</h1>
            <p>Ingresa el número de guía para consultar el estado, la ubicación y los movimientos registrados. También puedes escribirnos por WhatsApp si necesitas ayuda.</p>
        </div>
        <aside class="page-hero__aside">
            <small><?= icon('whatsapp') ?> Atención directa</small>
            <strong><?= e(SITE['whatsapp']) ?></strong>
            <a href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener">Escribir ahora <?= icon('arrow-up-right') ?></a>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="tracking-card">
            <form class="tracking-form" method="get" action="<?= e(url('rastreo.php')) ?>">
                <div class="field">
                    <label for="codigo">Número de guía</label>
                    <input class="input" type="text" id="codigo" name="codigo" value="<?= e($codigo) ?>" placeholder="Ejemplo: NX-2026-001" autocomplete="off" required>
                </div>
                <button class="btn btn--primary" type="submit"><?= icon('search') ?> Rastrear envío</button>
            </form>

            <div class="tracking-demo">
                <span>Prueba con:</span>
                <?php foreach (array_keys(ENVIOS_DEMO) as $demo): ?>
                    <a href="<?= e(url('rastreo.php?codigo=' . urlencode($demo))) ?>"><code><?= e($demo) ?></code></a>
                <?php endforeach; ?>
            </div>

            <?php if ($buscado && !$envio): ?>
                <div class="alert alert--error" style="margin-top:24px;">
                    <?= icon('alert') ?>
                    <span>No encontramos la guía <strong><?= e($codigo) ?></strong>. Verifica el número o comunícate con nuestro equipo de servicio al cliente.</span>
                </div>
            <?php endif; ?>

            <?php if ($envio): ?>
                <div class="tracking-result">
                    <div class="tracking-result__head">
                        <div>
                            <span class="tracking-result__code">Guía <?= e($codigo) ?></span>
                            <h2><?= e($envio['origen']) ?> <?= icon('arrow-right') ?> <?= e($envio['destino']) ?></h2>
                        </div>
                        <span class="badge <?= e(clase_estado($envio['estado'])) ?>"><?= icon('route') ?> <?= e($envio['estado']) ?></span>
                    </div>

                    <div class="tracking-meta">
                        <div><small>Destinatario</small><strong><?= e($envio['destinatario']) ?></strong></div>
                        <div><small>Modalidad</small><strong><?= e($envio['modalidad']) ?></strong></div>
                        <div><small>Peso</small><strong><?= e($envio['peso']) ?></strong></div>
                        <div><small>Entrega estimada</small><strong><?= e($envio['eta']) ?></strong></div>
                    </div>

                    <div class="timeline">
                        <?php foreach ($envio['eventos'] as $indice => $evento): ?>
                            <div class="timeline__item <?= $evento['completado'] ? 'is-done' : '' ?> <?= !$evento['completado'] && $indice > 0 && !$envio['eventos'][$indice - 1]['completado'] ? '' : '' ?>">
                                <span class="timeline__dot"></span>
                                <span class="timeline__date"><?= e($evento['fecha']) ?></span>
                                <h3><?= e($evento['titulo']) ?></h3>
                                <p><?= e($evento['detalle']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php elseif (!$buscado): ?>
                <div class="tracking-demo" style="margin-top:28px; padding-top:22px; border-top:1px solid var(--slate-100);">
                    <span>La guía aparece en la confirmación de tu envío y en la factura. Si no la encuentras, escríbenos y la consultamos contigo.</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section--light section--tight">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Tranquilidad en cada etapa</span>
            <h2>Información clara desde la recogida hasta la entrega</h2>
            <p>Registramos cada movimiento para que sepas qué está pasando con tu carga y puedas planear tu operación con confianza.</p>
        </div>
        <div class="values-grid">
            <article class="value-card">
                <span class="value-card__icon"><?= icon('box') ?></span>
                <h3>Recogida</h3>
                <p>Confirmamos la dirección, el horario y las condiciones de la carga antes de salir.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('route') ?></span>
                <h3>Tránsito</h3>
                <p>Seguimos la ruta y registramos cada cambio de ubicación o centro de conexión.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('check-circle') ?></span>
                <h3>Entrega</h3>
                <p>Notificamos cuando el envío está en reparto y confirmamos la entrega al destinatario.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('message') ?></span>
                <h3>Soporte</h3>
                <p>Atendemos inquietudes por teléfono, correo o WhatsApp durante todo el recorrido.</p>
            </article>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band__inner">
        <div>
            <h2>¿Necesitas ayuda con una guía?</h2>
            <p>Nuestro equipo puede revisar el estado de tu envío y darte una respuesta clara en minutos.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light" href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Escribir por WhatsApp</a>
            <a class="btn btn--ghost" href="<?= e(url('contacto.php')) ?>">Enviar un mensaje</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
