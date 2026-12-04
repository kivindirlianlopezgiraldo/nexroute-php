<?php
/**
 * Página de rutas y cobertura.
 *
 * Genera las rutas desde Quibdó a partir del catálogo de ciudades y permite
 * filtrarlas por destino y modalidad.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'Rutas y cobertura nacional · NexRoute';
$descripcion = 'Consulta las rutas de NexRoute desde Quibdó hacia Medellín, Bogotá, Cali, Buenaventura y el resto de Colombia.';
$pagina = 'rutas.php';

$frecuencias = [
    'Medellín' => 'Lunes a sábado',
    'Bogotá' => 'Lunes, miércoles y viernes',
    'Cali' => 'Lunes, miércoles y viernes',
    'Buenaventura' => 'Martes y jueves',
    'Pereira' => 'Lunes a viernes',
    'Manizales' => 'Martes y jueves',
    'Barranquilla' => 'Martes y sábado',
    'Cartagena' => 'Miércoles y sábado',
    'Santa Marta' => 'Martes y viernes',
    'Montería' => 'Lunes, miércoles y viernes',
    'Villavicencio' => 'Martes y jueves',
    'Pasto' => 'Miércoles y viernes',
    'Bucaramanga' => 'Lunes y jueves',
];

// Construyo el catálogo de rutas desde Quibdó.
$rutas = [];
foreach (CIUDADES as $ciudad => $datos) {
    if ($ciudad === 'Quibdó') {
        continue;
    }

    $modalidad = 'terrestre';
    if ($ciudad === 'Buenaventura') {
        $modalidad = 'maritimo';
    } elseif ($datos['distancia'] > 600 || $datos['zona'] === 'Caribe') {
        $modalidad = 'aereo';
    }

    $rutas[] = [
        'origen' => 'Quibdó',
        'destino' => $ciudad,
        'departamento' => $datos['departamento'],
        'modalidad' => $modalidad,
        'frecuencia' => $frecuencias[$ciudad] ?? 'Programada',
        'distancia' => $datos['distancia'],
    ];
}

$filtroDestino = trim((string) ($_GET['destino'] ?? ''));
$filtroModalidad = trim((string) ($_GET['modalidad'] ?? ''));

$rutasFiltradas = array_values(array_filter($rutas, static function (array $ruta) use ($filtroDestino, $filtroModalidad): bool {
    if ($filtroDestino !== '' && $ruta['destino'] !== $filtroDestino) {
        return false;
    }
    if ($filtroModalidad !== '' && $ruta['modalidad'] !== $filtroModalidad) {
        return false;
    }
    return true;
}));

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="<?= e(url('index.php')) ?>">Inicio</a>
                <?= icon('chevron-right') ?>
                <span>Rutas</span>
            </nav>
            <h1>Rutas y cobertura nacional</h1>
            <p>Conectamos Quibdó con los principales mercados del país. Consulta la modalidad, la frecuencia y una tarifa referencial para planear tu próximo envío.</p>
        </div>
        <aside class="page-hero__aside">
            <small><?= icon('route') ?> Cobertura</small>
            <strong>24 ciudades</strong>
            <a href="<?= e(url('contacto.php')) ?>">Consultar un destino <?= icon('arrow-up-right') ?></a>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="route-filter" method="get" action="<?= e(url('rutas.php')) ?>">
            <div class="field">
                <label for="destino">Destino</label>
                <select class="select" id="destino" name="destino">
                    <option value="">Todos los destinos</option>
                    <?php foreach ($rutas as $ruta): ?>
                        <option value="<?= e($ruta['destino']) ?>" <?= $filtroDestino === $ruta['destino'] ? 'selected' : '' ?>>
                            <?= e($ruta['destino']) ?> · <?= e($ruta['departamento']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="modalidad">Modalidad</label>
                <select class="select" id="modalidad" name="modalidad">
                    <option value="">Todas las modalidades</option>
                    <?php foreach (MODALIDADES as $clave => $modalidad): ?>
                        <option value="<?= e($clave) ?>" <?= $filtroModalidad === $clave ? 'selected' : '' ?>>
                            <?= e($modalidad['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn--primary" type="submit"><?= icon('search') ?> Filtrar rutas</button>
            <?php if ($filtroDestino !== '' || $filtroModalidad !== ''): ?>
                <a class="btn btn--outline" href="<?= e(url('rutas.php')) ?>">Limpiar</a>
            <?php endif; ?>
        </form>

        <div class="section-head__row" style="margin-top:36px; margin-bottom:0;">
            <div class="section-head" style="margin-bottom:0;">
                <span class="eyebrow"><?= count($rutasFiltradas) ?> rutas disponibles</span>
                <h2>Salidas desde Quibdó</h2>
            </div>
            <p class="form-note">Tarifas para 10 kg. El valor final depende del peso, dimensiones y servicios adicionales.</p>
        </div>

        <?php if ($rutasFiltradas): ?>
            <div class="route-cards">
                <?php foreach ($rutasFiltradas as $ruta): ?>
                    <?php $estimado = calcular_cotizacion($ruta['origen'], $ruta['destino'], 10, $ruta['modalidad']); ?>
                    <article class="route-card-public">
                        <div class="route-card-public__top">
                            <span class="route-card-public__mode">
                                <?= icon(MODALIDADES[$ruta['modalidad']]['icono']) ?>
                                <?= e(nombre_modalidad($ruta['modalidad'])) ?>
                            </span>
                            <span class="badge badge--neutral"><?= e($ruta['frecuencia']) ?></span>
                        </div>
                        <div class="route-card-public__path">
                            Quibdó <?= icon('arrow-right') ?> <?= e($ruta['destino']) ?>
                        </div>
                        <div class="route-card-public__meta">
                            <span><?= icon('calendar') ?> <?= e($estimado['dias_texto']) ?></span>
                            <span><?= icon('pin') ?> <?= e($ruta['departamento']) ?></span>
                            <span><?= icon('route') ?> <?= e($ruta['distancia']) ?> km</span>
                        </div>
                        <div class="route-card-public__footer">
                            <span>Desde</span>
                            <span class="route-card-public__price"><?= e(formato_cop($estimado['total'])) ?></span>
                        </div>
                        <a class="btn btn--outline btn--sm btn--block" style="margin-top:14px;" href="<?= e(url('cotizador.php')) ?>?origen=Quibd%C3%B3&destino=<?= e(urlencode($ruta['destino'])) ?>">
                            Cotizar esta ruta <?= icon('arrow-right') ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert--info" style="margin-top:24px;">
                <?= icon('alert') ?>
                <span>No encontramos rutas con esos filtros. Prueba con otro destino o modalidad, o escríbenos para cotizar un destino especial.</span>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section--dark section--tight">
    <div class="container">
        <div class="section-head section-head--center">
            <span class="eyebrow eyebrow--light">Cobertura estratégica</span>
            <h2>Un corredor logístico entre el Pacífico y el centro del país</h2>
            <p>Nuestra ubicación en Quibdó permite conectar la región con Medellín, Bogotá, Cali y el puerto de Buenaventura en tiempos competitivos.</p>
        </div>
        <div class="steps">
            <article class="step-card">
                <span class="step-card__icon"><?= icon('pin') ?></span>
                <h3>Quibdó</h3>
                <p>Centro de recibo, consolidación y despacho de carga hacia todo el país.</p>
            </article>
            <article class="step-card">
                <span class="step-card__icon"><?= icon('truck') ?></span>
                <h3>Medellín y Bogotá</h3>
                <p>Conexión terrestre y aérea para distribución en el centro del país.</p>
            </article>
            <article class="step-card">
                <span class="step-card__icon"><?= icon('ship') ?></span>
                <h3>Buenaventura</h3>
                <p>Enlace con la operación portuaria y la cadena de comercio exterior.</p>
            </article>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container cta-band__inner">
        <div>
            <h2>¿Tu destino no aparece en la lista?</h2>
            <p>Gestionamos rutas especiales y carga consolidada hacia nuevos destinos. Cuéntanos qué necesitas mover.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light" href="<?= e(url('contacto.php')) ?>">Solicitar ruta especial <?= icon('arrow-right') ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
