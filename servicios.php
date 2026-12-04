<?php
/**
 * Página de servicios: describe cada modalidad y sus condiciones operativas.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'Servicios de transporte y almacenamiento · NexRoute';
$descripcion = 'Carga terrestre, aérea, marítima y almacenamiento con cobertura nacional desde Quibdó, Chocó.';
$pagina = 'servicios.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="<?= e(url('index.php')) ?>">Inicio</a>
                <?= icon('chevron-right') ?>
                <span>Servicios</span>
            </nav>
            <h1>Soluciones que se adaptan a tu carga</h1>
            <p>Elegimos contigo la modalidad más conveniente según el tipo de mercancía, el destino y el tiempo disponible. Un solo aliado para toda la cadena logística.</p>
        </div>
        <aside class="page-hero__aside">
            <small><?= icon('phone') ?> Asesoría directa</small>
            <strong><?= e(SITE['telefono']) ?></strong>
            <a href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener">Escribir por WhatsApp <?= icon('arrow-up-right') ?></a>
        </aside>
    </div>
</section>

<div class="container">
    <?php foreach (SERVICIOS as $clave => $servicio): ?>
        <section class="service-detail" id="<?= e($clave) ?>">
            <div>
                <div class="service-detail__head">
                    <span class="service-detail__icon"><?= icon($servicio['icono']) ?></span>
                    <div>
                        <h2><?= e($servicio['nombre']) ?></h2>
                        <p><?= e($servicio['resumen']) ?></p>
                    </div>
                </div>
                <p class="service-detail__body"><?= e($servicio['descripcion']) ?></p>
                <ul class="service-detail__features">
                    <?php foreach ($servicio['caracteristicas'] as $caracteristica): ?>
                        <li><?= icon('check-circle') ?> <?= e($caracteristica) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <aside class="service-detail__aside">
                <h3>Condiciones del servicio</h3>
                <dl>
                    <div>
                        <dt>Tiempo estimado</dt>
                        <dd><?= e($servicio['tiempo']) ?></dd>
                    </div>
                    <div>
                        <dt>Cobertura</dt>
                        <dd>Nacional</dd>
                    </div>
                    <div>
                        <dt>Rastreo</dt>
                        <dd>Incluido</dd>
                    </div>
                    <div>
                        <dt>Seguro básico</dt>
                        <dd>Incluido</dd>
                    </div>
                </dl>
                <a class="btn btn--primary btn--block" href="<?= e(url('cotizador.php')) ?>">Cotizar <?= e($servicio['nombre']) ?> <?= icon('arrow-right') ?></a>
            </aside>
        </section>
    <?php endforeach; ?>
</div>

<section class="section section--light">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Valor agregado</span>
            <h2>Todo lo que necesitas alrededor del transporte</h2>
            <p>Complementamos cada envío con servicios que simplifican la operación de tu empresa.</p>
        </div>
        <div class="values-grid">
            <article class="value-card">
                <span class="value-card__icon"><?= icon('box') ?></span>
                <h3>Embalaje</h3>
                <p>Protegemos la mercancía con materiales adecuados para carga frágil, pesada o perecedera.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('shield') ?></span>
                <h3>Seguro adicional</h3>
                <p>Cobertura sobre el valor declarado para mercancías de alto valor o condiciones especiales.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('warehouse') ?></span>
                <h3>Almacenaje temporal</h3>
                <p>Espacio seguro para consolidar pedidos, preparar despachos o esperar la siguiente ruta.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('chart') ?></span>
                <h3>Reportes</h3>
                <p>Información mensual de envíos, costos y tiempos de entrega para la toma de decisiones.</p>
            </article>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band__inner">
        <div>
            <h2>¿No sabes qué modalidad elegir?</h2>
            <p>Cuéntanos qué necesitas mover y te recomendamos la mejor combinación de ruta, tiempo y costo.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light" href="<?= e(url('contacto.php')) ?>">Hablar con un asesor <?= icon('arrow-right') ?></a>
            <a class="btn btn--ghost" href="<?= e(url('cotizador.php')) ?>">Cotizar en línea</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
