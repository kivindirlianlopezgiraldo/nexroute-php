<?php
/**
 * Página de inicio del sitio NexRoute Multi-Modal.
 *
 * Presenta la propuesta de valor, los servicios, el componente frontend de
 * cotización, la cobertura y los canales de contacto.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'NexRoute Multi-Modal · Logística inteligente en Colombia';
$descripcion = 'Transporte de carga terrestre, aéreo y marítimo con seguimiento, cotización en línea y cobertura nacional desde Quibdó, Chocó.';
$pagina = 'index.php';

require __DIR__ . '/includes/header.php';
?>

<!-- ============================== HERO ============================== -->
<section class="hero">
    <div class="container hero__grid">
        <div class="hero__content">
            <span class="eyebrow eyebrow--light">Logística multimodal desde el Chocó</span>
            <h1>Tu carga, <span class="text-gradient">en el mejor camino.</span></h1>
            <p class="hero__lead">
                Movemos lo que tu negocio necesita con rutas terrestres, aéreas y marítimas,
                seguimiento en tiempo real y un equipo que conoce el territorio.
            </p>
            <div class="hero__actions">
                <a class="btn btn--amber" href="<?= e(url('cotizador.php')) ?>">
                    Cotizar mi envío <?= icon('arrow-right') ?>
                </a>
                <a class="btn btn--ghost" href="<?= e(url('rastreo.php')) ?>">
                    <?= icon('search') ?> Rastrear una guía
                </a>
            </div>
            <div class="hero__trust">
                <div class="hero__avatars" aria-hidden="true">
                    <span class="hero__avatar">MR</span>
                    <span class="hero__avatar">AM</span>
                    <span class="hero__avatar">LC</span>
                </div>
                <p>
                    <span class="stars" aria-label="Calificación de 5 estrellas">★★★★★</span>
                    <strong>+1.250 envíos</strong> gestionados con clientes de Quibdó y toda Colombia.
                </p>
            </div>
        </div>

        <div class="hero__visual" aria-label="Ejemplo de seguimiento de un envío">
            <div class="float-card float-card--one">
                <span class="float-card__icon"><?= icon('check-circle') ?></span>
                <span>Entrega confirmada<small>Medellín · hace 2 días</small></span>
            </div>

            <div class="route-card">
                <div class="route-card__top">
                    <div>
                        <span class="route-card__label">Envío en curso</span>
                        <div class="route-card__code">NX-2026-001</div>
                    </div>
                    <span class="route-card__live">En tránsito</span>
                </div>

                <div class="route-path">
                    <div class="route-path__point">
                        <small>Origen</small>
                        <strong>Quibdó</strong>
                    </div>
                    <div class="route-path__line" aria-hidden="true">
                        <span class="route-path__truck"><?= icon('truck') ?></span>
                    </div>
                    <div class="route-path__point route-path__point--end">
                        <small>Destino</small>
                        <strong>Bogotá</strong>
                    </div>
                </div>

                <div class="route-card__meta">
                    <div><small>Modalidad</small><strong>Aéreo</strong></div>
                    <div><small>Peso</small><strong>18 kg</strong></div>
                    <div><small>Llegada</small><strong>04 dic</strong></div>
                </div>

                <div class="route-card__steps">
                    <div class="route-step is-done">
                        <span class="route-step__dot"><?= icon('check') ?></span>
                        Recibido en Quibdó
                    </div>
                    <div class="route-step is-done">
                        <span class="route-step__dot"><?= icon('check') ?></span>
                        En centro de conexión
                    </div>
                    <div class="route-step is-current">
                        <span class="route-step__dot"><?= icon('truck') ?></span>
                        En reparto en Bogotá
                    </div>
                </div>
            </div>

            <div class="float-card float-card--two">
                <span class="float-card__icon"><?= icon('clock') ?></span>
                <span>98,2% a tiempo<small>Entregas del último año</small></span>
            </div>
        </div>
    </div>

    <div class="container hero__stats">
        <?php foreach (INDICADORES as $indicador): ?>
            <div class="stat">
                <span class="stat__icon"><?= icon($indicador['icono']) ?></span>
                <div>
                    <strong><?= e($indicador['valor']) ?></strong>
                    <span><?= e($indicador['etiqueta']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ========================== BANDA DE CONFIANZA ========================== -->
<div class="trust-band">
    <div class="container trust-band__inner">
        <span class="trust-band__label">Operación respaldada por</span>
        <div class="trust-band__items">
            <span class="trust-band__item"><?= icon('shield') ?> Seguro de mercancía</span>
            <span class="trust-band__item"><?= icon('route') ?> Seguimiento satelital</span>
            <span class="trust-band__item"><?= icon('clock') ?> Entregas programadas</span>
            <span class="trust-band__item"><?= icon('briefcase') ?> Facturación electrónica</span>
        </div>
    </div>
</div>

<!-- ============================== SERVICIOS ============================== -->
<section class="section" id="servicios">
    <div class="container">
        <div class="section-head section-head__row">
            <div class="section-head">
                <span class="eyebrow">Soluciones logísticas</span>
                <h2>Un servicio para cada tipo de carga</h2>
                <p>Combinamos medios de transporte y almacenamiento para que tu mercancía llegue de forma segura, rápida y trazable.</p>
            </div>
            <a class="link-arrow" href="<?= e(url('servicios.php')) ?>">Ver todos los servicios <?= icon('arrow-right') ?></a>
        </div>

        <div class="services-grid">
            <?php foreach (SERVICIOS as $clave => $servicio): ?>
                <article class="service-card reveal">
                    <span class="service-card__icon"><?= icon($servicio['icono']) ?></span>
                    <h3><?= e($servicio['nombre']) ?></h3>
                    <p><?= e($servicio['resumen']) ?></p>
                    <div class="service-card__footer">
                        <span class="service-card__time"><?= e($servicio['tiempo']) ?></span>
                        <a class="service-card__link" href="<?= e(url('servicios.php#' . $clave)) ?>" aria-label="Conocer <?= e($servicio['nombre']) ?>">
                            <?= icon('arrow-up-right') ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== CÓMO FUNCIONA ============================== -->
<section class="section section--dark" id="como-funciona">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow eyebrow--light">Así de simple</span>
            <h2>De la cotización a la entrega, sin complicaciones</h2>
            <p>Tres pasos claros para mover tu carga con acompañamiento en cada etapa del recorrido.</p>
        </div>

        <div class="steps">
            <article class="step-card">
                <span class="step-card__icon"><?= icon('spark') ?></span>
                <h3>Cotiza tu envío</h3>
                <p>Indica el origen, el destino, el peso y la modalidad. Recibe una tarifa estimada al instante.</p>
            </article>
            <article class="step-card">
                <span class="step-card__icon"><?= icon('box') ?></span>
                <h3>Programa la recogida</h3>
                <p>Confirmamos la ruta, coordinamos la recogida y preparamos la guía con número de seguimiento.</p>
            </article>
            <article class="step-card">
                <span class="step-card__icon"><?= icon('route') ?></span>
                <h3>Sigue tu carga</h3>
                <p>Consulta el estado en línea o escríbenos por WhatsApp. Te avisamos cuando esté en reparto.</p>
            </article>
        </div>
    </div>
</section>

<!-- ============================== COTIZADOR ============================== -->
<section class="section section--teal" id="cotizador">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Componente frontend</span>
            <h2>Calcula tu envío en segundos</h2>
            <p>Selecciona la ruta y la modalidad. El cotizador consulta la API en PHP y te muestra una estimación inmediata.</p>
        </div>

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
                                    <option value="<?= e($ciudad) ?>" <?= $ciudad === 'Quibdó' ? 'selected' : '' ?>>
                                        <?= e($ciudad) ?> · <?= e($datosCiudad['departamento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="destino">Ciudad de destino <span class="required">*</span></label>
                            <select class="select" id="destino" name="destino" required>
                                <?php foreach (CIUDADES as $ciudad => $datosCiudad): ?>
                                    <option value="<?= e($ciudad) ?>" <?= $ciudad === 'Bogotá' ? 'selected' : '' ?>>
                                        <?= e($ciudad) ?> · <?= e($datosCiudad['departamento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="peso">Peso aproximado (kg) <span class="required">*</span></label>
                            <input class="input" type="number" id="peso" name="peso" min="1" max="5000" step="0.5" value="18" required>
                            <span class="field__help">Entre 1 y 5.000 kg. Para cargas mayores, contáctanos.</span>
                        </div>
                        <div class="field">
                            <label for="modalidad">Modalidad <span class="required">*</span></label>
                            <select class="select" id="modalidad" name="modalidad" required>
                                <?php foreach (MODALIDADES as $clave => $modalidad): ?>
                                    <option value="<?= e($clave) ?>" <?= $clave === 'aereo' ? 'selected' : '' ?>>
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

<!-- ============================== RUTAS ============================== -->
<section class="section" id="rutas">
    <div class="container">
        <div class="section-head section-head__row">
            <div class="section-head">
                <span class="eyebrow">Cobertura nacional</span>
                <h2>Rutas que conectan territorio y oportunidades</h2>
                <p>Salimos de Quibdó hacia los principales destinos del país con frecuencias programadas y operación puerta a puerta.</p>
            </div>
            <a class="link-arrow" href="<?= e(url('rutas.php')) ?>">Explorar todas las rutas <?= icon('arrow-right') ?></a>
        </div>

        <div class="routes-layout">
            <div class="routes-card">
                <div class="routes-card__head">
                    <h3>Rutas destacadas</h3>
                    <span>Tarifa referencial para 10 kg</span>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Ruta</th>
                                <th>Modalidad</th>
                                <th>Frecuencia</th>
                                <th>Desde</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (RUTAS_DESTACADAS as $ruta): ?>
                                <?php $estimado = calcular_cotizacion($ruta['origen'], $ruta['destino'], 10, $ruta['modalidad']); ?>
                                <tr>
                                    <td>
                                        <span class="table__route">
                                            <strong><?= e($ruta['origen']) ?></strong>
                                            <?= icon('arrow-right') ?>
                                            <strong><?= e($ruta['destino']) ?></strong>
                                        </span>
                                    </td>
                                    <td><?= e(nombre_modalidad($ruta['modalidad'])) ?></td>
                                    <td><?= e($ruta['frecuencia']) ?></td>
                                    <td><strong><?= e(formato_cop($estimado['total'])) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="coverage-card">
                <h3>Presencia en el Pacífico</h3>
                <p>Nuestra base operativa en Quibdó nos permite conectar el Chocó con el resto del país y con el puerto de Buenaventura.</p>
                <ul class="coverage-list">
                    <li><span><?= icon('pin') ?> Quibdó</span><strong>Sede principal</strong></li>
                    <li><span><?= icon('pin') ?> Medellín</span><strong>Centro de conexión</strong></li>
                    <li><span><?= icon('pin') ?> Bogotá</span><strong>Distribución nacional</strong></li>
                    <li><span><?= icon('pin') ?> Buenaventura</span><strong>Operación portuaria</strong></li>
                </ul>
                <div class="coverage-card__footer">
                    <?= icon('globe') ?> 24 ciudades conectadas y cobertura hacia nuevos destinos.
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- ============================== TESTIMONIOS ============================== -->
<section class="section section--light">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Clientes que confían</span>
            <h2>Relaciones que se construyen con cumplimiento</h2>
            <p>Empresas y emprendedores del Chocó y Colombia nos eligen para mover su operación todos los días.</p>
        </div>

        <div class="testimonials">
            <?php foreach (TESTIMONIOS as $testimonio): ?>
                <article class="testimonial reveal">
                    <div class="testimonial__stars" aria-label="5 de 5 estrellas">★★★★★</div>
                    <blockquote>“<?= e($testimonio['texto']) ?>”</blockquote>
                    <div class="testimonial__author">
                        <span class="testimonial__avatar"><?= e($testimonio['iniciales']) ?></span>
                        <div>
                            <strong><?= e($testimonio['nombre']) ?></strong>
                            <small><?= e($testimonio['cargo']) ?></small>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== FAQ ============================== -->
<section class="section" id="preguntas">
    <div class="container faq-grid">
        <div class="faq-side">
            <span class="eyebrow">Preguntas frecuentes</span>
            <h2>Resolvemos tus dudas antes de despachar</h2>
            <p>Si necesitas información adicional sobre tarifas, cobertura o tiempos de entrega, nuestro equipo está listo para ayudarte.</p>
            <a class="btn btn--outline" href="<?= e(url('contacto.php')) ?>">Hablar con un asesor <?= icon('arrow-right') ?></a>
        </div>

        <div class="faq-list">
            <?php foreach (PREGUNTAS as $indice => $pregunta): ?>
                <div class="faq-item<?= $indice === 0 ? ' is-open' : '' ?>">
                    <button class="faq-question" type="button" aria-expanded="<?= $indice === 0 ? 'true' : 'false' ?>">
                        <?= e($pregunta['pregunta']) ?>
                        <?= icon('chevron-down') ?>
                    </button>
                    <div class="faq-answer">
                        <?= e($pregunta['respuesta']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================== CTA ============================== -->
<section class="cta-band">
    <div class="container cta-band__inner">
        <div>
            <h2>¿Listo para mover tu próxima carga?</h2>
            <p>Cuéntanos qué necesitas y recibe acompañamiento de un asesor para elegir la mejor ruta, modalidad y tiempo de entrega.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light" href="<?= e(url('cotizador.php')) ?>">Cotizar ahora <?= icon('arrow-right') ?></a>
            <a class="btn btn--ghost" href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
