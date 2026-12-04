<?php
/**
 * Página del cotizador: versión completa del componente frontend.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'Cotizador de envíos · NexRoute';
$descripcion = 'Calcula la tarifa estimada de tu envío terrestre, aéreo o marítimo desde Quibdó hacia cualquier destino de Colombia.';
$pagina = 'cotizador.php';

$origenSeleccionado = trim((string) ($_GET['origen'] ?? 'Quibdó'));
$destinoSeleccionado = trim((string) ($_GET['destino'] ?? 'Bogotá'));
$modalidadSeleccionada = trim((string) ($_GET['modalidad'] ?? 'aereo'));

if (!isset(CIUDADES[$origenSeleccionado])) {
    $origenSeleccionado = 'Quibdó';
}
if (!isset(CIUDADES[$destinoSeleccionado])) {
    $destinoSeleccionado = 'Bogotá';
}
if (!isset(MODALIDADES[$modalidadSeleccionada])) {
    $modalidadSeleccionada = 'aereo';
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="<?= e(url('index.php')) ?>">Inicio</a>
                <?= icon('chevron-right') ?>
                <span>Cotizador</span>
            </nav>
            <h1>Cotiza tu envío en segundos</h1>
            <p>Selecciona el origen, el destino, el peso y la modalidad. El sistema calcula una tarifa referencial y el tiempo estimado de tránsito.</p>
        </div>
        <aside class="page-hero__aside">
            <small><?= icon('spark') ?> Respuesta inmediata</small>
            <strong>Sin registro previo</strong>
            <a href="<?= e(url('contacto.php')) ?>">¿Necesitas una tarifa especial? <?= icon('arrow-up-right') ?></a>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="calculator">
            <div class="calculator__form-card">
                <h3>Datos del envío</h3>
                <p>Los campos marcados con <span style="color:var(--danger)">*</span> son obligatorios.</p>

                <form id="quote-form" action="<?= e(url('api/cotizar.php')) ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="form-grid">
                        <div class="field">
                            <label for="origen">Ciudad de origen <span class="required">*</span></label>
                            <select class="select" id="origen" name="origen" required>
                                <?php foreach (CIUDADES as $ciudad => $datosCiudad): ?>
                                    <option value="<?= e($ciudad) ?>" <?= $ciudad === $origenSeleccionado ? 'selected' : '' ?>>
                                        <?= e($ciudad) ?> · <?= e($datosCiudad['departamento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="destino">Ciudad de destino <span class="required">*</span></label>
                            <select class="select" id="destino" name="destino" required>
                                <?php foreach (CIUDADES as $ciudad => $datosCiudad): ?>
                                    <option value="<?= e($ciudad) ?>" <?= $ciudad === $destinoSeleccionado ? 'selected' : '' ?>>
                                        <?= e($ciudad) ?> · <?= e($datosCiudad['departamento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="peso">Peso aproximado (kg) <span class="required">*</span></label>
                            <input class="input" type="number" id="peso" name="peso" min="1" max="5000" step="0.5" value="10" required>
                            <span class="field__help">Entre 1 y 5.000 kg. Para cargas mayores, contáctanos.</span>
                        </div>
                        <div class="field">
                            <label for="modalidad">Modalidad <span class="required">*</span></label>
                            <select class="select" id="modalidad" name="modalidad" required>
                                <?php foreach (MODALIDADES as $clave => $modalidad): ?>
                                    <option value="<?= e($clave) ?>" <?= $clave === $modalidadSeleccionada ? 'selected' : '' ?>>
                                        <?= e($modalidad['nombre']) ?> · desde <?= e(formato_cop($modalidad['tarifa_kg'])) ?>/kg
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert--error" id="quote-error" role="alert" hidden></div>

                    <div class="form-actions">
                        <button class="btn btn--primary" type="submit">
                            Calcular tarifa <?= icon('arrow-right') ?>
                        </button>
                        <span class="form-note">Estimación informativa. No incluye embalaje especial ni seguro adicional.</span>
                    </div>
                </form>
            </div>

            <div class="calculator__result" id="quote-panel">
                <div class="calculator__result-head">
                    <span>Tarifa estimada</span>
                    <span class="badge badge--warning"><?= icon('spark') ?> Cálculo en línea</span>
                </div>

                <div class="calculator__placeholder" id="quote-placeholder">
                    <?= icon('route') ?>
                    <h3>Tu ruta empieza aquí</h3>
                    <p>Completa los datos del envío y presiona “Calcular tarifa” para ver el valor estimado y el tiempo de tránsito.</p>
                </div>

                <div class="quote-result" id="quote-result" aria-live="polite">
                    <div class="quote-result__route">
                        <strong data-quote-origen>Quibdó</strong>
                        <?= icon('arrow-right') ?>
                        <strong data-quote-destino>Bogotá</strong>
                    </div>
                    <div class="quote-result__price">
                        <span data-quote-precio>$0 COP</span>
                        <small>valor estimado</small>
                    </div>
                    <div class="quote-result__meta">
                        <span><?= icon('clock') ?><span data-quote-dias>—</span></span>
                        <span><?= icon('weight') ?><span data-quote-peso>—</span></span>
                        <span><?= icon('truck') ?><span data-quote-modalidad>—</span></span>
                        <span><?= icon('pin') ?><span data-quote-distancia>—</span></span>
                    </div>
                    <div class="quote-breakdown">
                        <div><span>Flete base + distancia + peso</span><strong data-quote-flete>—</strong></div>
                        <div><span>Seguro de mercancía (2%)</span><strong data-quote-seguro>—</strong></div>
                        <div><span>Manejo operativo</span><strong data-quote-manejo>—</strong></div>
                    </div>
                    <p class="quote-result__note">
                        Tarifa referencial sujeta a verificación de dimensiones, embalaje y disponibilidad de ruta.
                        Un asesor confirmará el valor final antes de despachar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--light">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Cómo leer tu cotización</span>
            <h2>Transparencia antes de despachar</h2>
            <p>La estimación incluye los componentes principales del servicio. El valor final se confirma después de revisar la carga.</p>
        </div>
        <div class="values-grid">
            <article class="value-card">
                <span class="value-card__icon"><?= icon('route') ?></span>
                <h3>Flete</h3>
                <p>Suma la base operativa, la distancia entre ciudades y el peso de la mercancía según la modalidad.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('shield') ?></span>
                <h3>Seguro básico</h3>
                <p>Incluye una cobertura del 2% sobre el flete. Para carga de alto valor puedes ampliar la póliza.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('box') ?></span>
                <h3>Manejo operativo</h3>
                <p>Cubre recibo, verificación, consolidación y despacho en el centro de operaciones.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon"><?= icon('alert') ?></span>
                <h3>Valor final</h3>
                <p>Puede variar por dimensiones, embalaje especial, recogida, disponibilidad o condiciones de la vía.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container faq-grid">
        <div class="faq-side">
            <span class="eyebrow">Antes de cotizar</span>
            <h2>Lo que debes tener a mano</h2>
            <p>Con estos datos podemos darte una estimación más precisa y preparar la operación sin contratiempos.</p>
            <a class="btn btn--outline" href="<?= e(url('contacto.php')) ?>">Solicitar asesoría <?= icon('arrow-right') ?></a>
        </div>
        <div class="faq-list">
            <div class="faq-item is-open">
                <button class="faq-question" type="button" aria-expanded="true">
                    Peso y dimensiones de la carga
                    <?= icon('chevron-down') ?>
                </button>
                <div class="faq-answer">El peso real y las dimensiones permiten calcular la capacidad del vehículo y el espacio necesario. Si la carga es voluminosa, el precio puede variar.</div>
            </div>
            <div class="faq-item">
                <button class="faq-question" type="button" aria-expanded="false">
                    Dirección de recogida y entrega
                    <?= icon('chevron-down') ?>
                </button>
                <div class="faq-answer">Indica si el servicio es puerta a puerta o si la carga se entrega en nuestras instalaciones. También nos ayuda conocer horarios y restricciones de acceso.</div>
            </div>
            <div class="faq-item">
                <button class="faq-question" type="button" aria-expanded="false">
                    Tipo de mercancía y embalaje
                    <?= icon('chevron-down') ?>
                </button>
                <div class="faq-answer">Cuéntanos si es carga seca, refrigerada, frágil o de alto valor. Algunos productos requieren embalaje especial o condiciones de manipulación.</div>
            </div>
            <div class="faq-item">
                <button class="faq-question" type="button" aria-expanded="false">
                    Fecha y flexibilidad de entrega
                    <?= icon('chevron-down') ?>
                </button>
                <div class="faq-answer">Si tienes una fecha límite, lo revisamos antes de confirmar. También podemos proponer alternativas si la ruta presenta novedades.</div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band__inner">
        <div>
            <h2>¿Quieres confirmar la tarifa con un asesor?</h2>
            <p>Envíanos los detalles de tu carga y te contactamos con una propuesta formal.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light" href="<?= e(url('contacto.php')) ?>">Solicitar cotización formal <?= icon('arrow-right') ?></a>
            <a class="btn btn--ghost" href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
