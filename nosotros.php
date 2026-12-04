<?php
/**
 * Página institucional: historia, propósito, valores y equipo.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'Nosotros · NexRoute Multi-Modal';
$descripcion = 'Conoce la historia, el propósito y el equipo detrás de NexRoute, la plataforma logística que conecta el Chocó con Colombia.';
$pagina = 'nosotros.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="<?= e(url('index.php')) ?>">Inicio</a>
                <?= icon('chevron-right') ?>
                <span>Nosotros</span>
            </nav>
            <h1>Logística con raíces en el territorio</h1>
            <p>Nacimos en Quibdó con la convicción de que el Chocó puede estar mejor conectado. Hoy movemos carga y construimos confianza con empresas y emprendedores de todo el país.</p>
        </div>
        <aside class="page-hero__aside">
            <small><?= icon('calendar') ?> Trayectoria</small>
            <strong>12 años conectando regiones</strong>
            <a href="<?= e(url('contacto.php')) ?>">Conoce nuestro equipo <?= icon('arrow-up-right') ?></a>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container about-grid">
        <div class="about-copy">
            <span class="eyebrow">Nuestra historia</span>
            <h2>De una necesidad local a una operación multimodal</h2>
            <p>NexRoute comenzó como una pequeña operación de transporte terrestre entre Quibdó y Medellín. La demanda de nuestros clientes nos llevó a integrar carga aérea, operación portuaria y almacenamiento para ofrecer una solución completa.</p>
            <p>Hoy somos un equipo interdisciplinario que combina conocimiento del territorio, tecnología y una red de aliados para que cada envío llegue a su destino con información clara y tiempos confiables.</p>
            <div class="about-numbers">
                <div class="about-number"><strong>1.250+</strong><span>Envíos gestionados</span></div>
                <div class="about-number"><strong>24</strong><span>Ciudades conectadas</span></div>
                <div class="about-number"><strong>98,2%</strong><span>Entregas a tiempo</span></div>
                <div class="about-number"><strong>12</strong><span>Años de experiencia</span></div>
            </div>
        </div>

        <div class="about-visual" aria-hidden="true">
            <div class="about-visual__route">
                <svg viewBox="0 0 520 420" fill="none">
                    <path d="M80 300 C 150 240, 190 220, 250 210 S 380 170, 450 90" stroke="rgba(255,255,255,.28)" stroke-width="2" stroke-dasharray="7 9"/>
                    <path d="M80 300 C 150 240, 190 220, 250 210 S 380 170, 450 90" stroke="rgba(247,183,51,.72)" stroke-width="2" stroke-dasharray="2 12"/>
                    <circle cx="80" cy="300" r="10" fill="#12a8a3"/>
                    <circle cx="80" cy="300" r="18" stroke="rgba(18,168,163,.35)" stroke-width="2"/>
                    <circle cx="250" cy="210" r="8" fill="#f7b733"/>
                    <circle cx="450" cy="90" r="10" fill="#12a8a3"/>
                    <circle cx="450" cy="90" r="18" stroke="rgba(18,168,163,.35)" stroke-width="2"/>
                    <text x="52" y="338" fill="rgba(255,255,255,.85)" font-family="Segoe UI, sans-serif" font-size="13" font-weight="600">Quibdó</text>
                    <text x="220" y="248" fill="rgba(255,255,255,.65)" font-family="Segoe UI, sans-serif" font-size="12">Medellín</text>
                    <text x="412" y="70" fill="rgba(255,255,255,.85)" font-family="Segoe UI, sans-serif" font-size="13" font-weight="600">Bogotá</text>
                </svg>
            </div>
            <div class="about-visual__card">
                <strong>Operación multimodal</strong>
                <span>Tierra, aire y mar conectados en una sola cadena logística.</span>
            </div>
        </div>
    </div>
</section>

<section class="section section--light">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Propósito</span>
            <h2>Mover carga también es mover desarrollo</h2>
            <p>Trabajamos para que las empresas del Chocó puedan crecer, llegar a nuevos mercados y competir con las mismas oportunidades que las grandes ciudades.</p>
        </div>

        <div class="about-grid" style="gap:28px;">
            <article class="value-card" style="padding:28px;">
                <span class="value-card__icon"><?= icon('target') ?></span>
                <h3>Misión</h3>
                <p>Prestar servicios logísticos seguros, eficientes y trazables que conecten al Chocó con Colombia, adaptándose a las necesidades de cada cliente y generando valor para el territorio.</p>
            </article>
            <article class="value-card" style="padding:28px;">
                <span class="value-card__icon"><?= icon('globe') ?></span>
                <h3>Visión</h3>
                <p>Ser en 2030 la plataforma logística de referencia del Pacífico colombiano, reconocida por su confiabilidad, su uso responsable de la tecnología y su compromiso con las comunidades.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow">Lo que nos define</span>
            <h2>Valores que se ven en cada envío</h2>
        </div>
        <div class="values-grid">
            <?php foreach (VALORES as $valor): ?>
                <article class="value-card">
                    <span class="value-card__icon"><?= icon($valor['icono']) ?></span>
                    <h3><?= e($valor['titulo']) ?></h3>
                    <p><?= e($valor['texto']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow eyebrow--light">Nuestro equipo</span>
            <h2>Personas que conocen el camino</h2>
            <p>Un equipo cercano, con experiencia en transporte, tecnología y servicio al cliente.</p>
        </div>
        <div class="team-grid">
            <article class="team-card">
                <span class="team-card__avatar">KL</span>
                <h3>Kivin López</h3>
                <p>Dirección de operaciones</p>
            </article>
            <article class="team-card">
                <span class="team-card__avatar">AM</span>
                <h3>Andrea Mosquera</h3>
                <p>Coordinación logística</p>
            </article>
            <article class="team-card">
                <span class="team-card__avatar">JR</span>
                <h3>Julián Rentería</h3>
                <p>Experiencia de cliente</p>
            </article>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band__inner">
        <div>
            <h2>Construyamos juntos una cadena más eficiente</h2>
            <p>Si buscas un aliado logístico que entienda tu operación y el territorio, hablemos.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light" href="<?= e(url('contacto.php')) ?>">Contactar a NexRoute <?= icon('arrow-right') ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
