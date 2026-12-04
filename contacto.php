<?php
/**
 * Página de contacto.
 *
 * Procesa el formulario con validación en servidor, protección CSRF y
 * almacenamiento de los mensajes en SQLite para su gestión en el panel.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/icons.php';

$titulo = 'Contacto · NexRoute Multi-Modal';
$descripcion = 'Solicita una cotización, resuelve tus dudas o agenda una reunión con el equipo de NexRoute en Quibdó.';
$pagina = 'contacto.php';

$errores = [];
$valores = [
    'nombre' => '',
    'email' => '',
    'telefono' => '',
    'asunto' => '',
    'mensaje' => '',
    'acepta' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = [
        'nombre' => trim((string) ($_POST['nombre'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
        'telefono' => trim((string) ($_POST['telefono'] ?? '')),
        'asunto' => trim((string) ($_POST['asunto'] ?? '')),
        'mensaje' => trim((string) ($_POST['mensaje'] ?? '')),
        'acepta' => isset($_POST['acepta']) ? '1' : '',
    ];

    if (!csrf_valido((string) ($_POST['csrf'] ?? ''))) {
        $errores['general'] = 'La sesión expiró. Recarga la página e intenta de nuevo.';
    }

    if (trim((string) ($_POST['sitio_web'] ?? '')) !== '') {
        $errores['general'] = 'No fue posible procesar el formulario.';
    }

    if (mb_strlen($valores['nombre']) < 3 || mb_strlen($valores['nombre']) > 80) {
        $errores['nombre'] = 'Escribe tu nombre completo (entre 3 y 80 caracteres).';
    }

    if (!filter_var($valores['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($valores['email']) > 120) {
        $errores['email'] = 'Escribe un correo electrónico válido.';
    }

    if ($valores['telefono'] !== '' && !preg_match('/^[0-9+()\s.\-]{7,20}$/', $valores['telefono'])) {
        $errores['telefono'] = 'El teléfono solo debe contener números y signos de contacto.';
    }

    if (mb_strlen($valores['asunto']) < 3 || mb_strlen($valores['asunto']) > 120) {
        $errores['asunto'] = 'Indica un asunto de entre 3 y 120 caracteres.';
    }

    if (mb_strlen($valores['mensaje']) < 20 || mb_strlen($valores['mensaje']) > 2000) {
        $errores['mensaje'] = 'Cuéntanos un poco más: el mensaje debe tener entre 20 y 2.000 caracteres.';
    }

    if ($valores['acepta'] !== '1') {
        $errores['acepta'] = 'Debes autorizar el tratamiento de tus datos para continuar.';
    }

    if (!$errores) {
        try {
            $stmt = db()->prepare(
                'INSERT INTO mensajes (nombre, email, telefono, asunto, mensaje, estado, creado_en)
                 VALUES (:nombre, :email, :telefono, :asunto, :mensaje, "nuevo", :creado_en)'
            );
            $stmt->execute([
                ':nombre' => $valores['nombre'],
                ':email' => $valores['email'],
                ':telefono' => $valores['telefono'] !== '' ? $valores['telefono'] : null,
                ':asunto' => $valores['asunto'],
                ':mensaje' => $valores['mensaje'],
                ':creado_en' => date('Y-m-d H:i:s'),
            ]);

            flash('success', 'Recibimos tu mensaje. Un asesor de NexRoute se comunicará contigo muy pronto.');
            redirigir('contacto.php');
        } catch (Throwable $excepcion) {
            error_log('Error al guardar mensaje: ' . $excepcion->getMessage());
            $errores['general'] = 'No fue posible guardar tu mensaje. Intenta de nuevo en unos minutos.';
        }
    }

    if ($errores) {
        http_response_code(422);
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container page-hero__grid">
        <div>
            <nav class="breadcrumb" aria-label="Ruta de navegación">
                <a href="<?= e(url('index.php')) ?>">Inicio</a>
                <?= icon('chevron-right') ?>
                <span>Contacto</span>
            </nav>
            <h1>Hablemos de tu próxima carga</h1>
            <p>Cuéntanos qué necesitas mover, desde dónde y para cuándo. Te respondemos con una propuesta clara y el acompañamiento de un asesor.</p>
        </div>
        <aside class="page-hero__aside">
            <small><?= icon('clock') ?> Tiempo de respuesta</small>
            <strong>Menos de 24 horas hábiles</strong>
            <a href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener">Atención inmediata por WhatsApp <?= icon('arrow-up-right') ?></a>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-info">
            <article class="contact-info__card">
                <span class="contact-info__icon"><?= icon('pin') ?></span>
                <div>
                    <strong>Oficina principal</strong>
                    <p><?= e(SITE['direccion']) ?></p>
                </div>
            </article>
            <article class="contact-info__card">
                <span class="contact-info__icon"><?= icon('phone') ?></span>
                <div>
                    <strong>Teléfono</strong>
                    <a href="tel:<?= e(str_replace(' ', '', SITE['telefono'])) ?>"><?= e(SITE['telefono']) ?></a>
                    <a href="<?= e(SITE['whatsapp_url']) ?>" target="_blank" rel="noopener">WhatsApp: <?= e(SITE['whatsapp']) ?></a>
                </div>
            </article>
            <article class="contact-info__card">
                <span class="contact-info__icon"><?= icon('mail') ?></span>
                <div>
                    <strong>Correo electrónico</strong>
                    <a href="mailto:<?= e(SITE['correo']) ?>"><?= e(SITE['correo']) ?></a>
                </div>
            </article>
            <article class="contact-info__card">
                <span class="contact-info__icon"><?= icon('clock') ?></span>
                <div>
                    <strong>Horario de atención</strong>
                    <p><?= e(SITE['horario']) ?></p>
                </div>
            </article>
        </div>

        <div class="contact-form-card">
            <h2>Envíanos un mensaje</h2>
            <p>Completa el formulario y un asesor se pondrá en contacto contigo.</p>

            <?php if (isset($errores['general'])): ?>
                <div class="alert alert--error" style="margin-top:18px;" role="alert">
                    <?= icon('alert') ?>
                    <span><?= e($errores['general']) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('contacto.php')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="honeypot" aria-hidden="true">
                    <label for="sitio_web">No completar este campo</label>
                    <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-grid">
                    <div class="field<?= isset($errores['nombre']) ? ' has-error' : '' ?>">
                        <label for="nombre">Nombre completo <span class="required">*</span></label>
                        <input class="input" type="text" id="nombre" name="nombre" value="<?= e($valores['nombre']) ?>" maxlength="80" autocomplete="name" required>
                        <?php if (isset($errores['nombre'])): ?><span class="field__error"><?= e($errores['nombre']) ?></span><?php endif; ?>
                    </div>

                    <div class="field<?= isset($errores['email']) ? ' has-error' : '' ?>">
                        <label for="email">Correo electrónico <span class="required">*</span></label>
                        <input class="input" type="email" id="email" name="email" value="<?= e($valores['email']) ?>" maxlength="120" autocomplete="email" required>
                        <?php if (isset($errores['email'])): ?><span class="field__error"><?= e($errores['email']) ?></span><?php endif; ?>
                    </div>

                    <div class="field<?= isset($errores['telefono']) ? ' has-error' : '' ?>">
                        <label for="telefono">Teléfono o WhatsApp</label>
                        <input class="input" type="tel" id="telefono" name="telefono" value="<?= e($valores['telefono']) ?>" maxlength="20" autocomplete="tel">
                        <?php if (isset($errores['telefono'])): ?><span class="field__error"><?= e($errores['telefono']) ?></span><?php endif; ?>
                    </div>

                    <div class="field<?= isset($errores['asunto']) ? ' has-error' : '' ?>">
                        <label for="asunto">Asunto <span class="required">*</span></label>
                        <input class="input" type="text" id="asunto" name="asunto" value="<?= e($valores['asunto']) ?>" maxlength="120" required>
                        <?php if (isset($errores['asunto'])): ?><span class="field__error"><?= e($errores['asunto']) ?></span><?php endif; ?>
                    </div>

                    <div class="field field--full<?= isset($errores['mensaje']) ? ' has-error' : '' ?>">
                        <label for="mensaje">Mensaje <span class="required">*</span></label>
                        <textarea class="textarea" id="mensaje" name="mensaje" maxlength="2000" placeholder="Describe la carga, el origen, el destino y la fecha estimada." required><?= e($valores['mensaje']) ?></textarea>
                        <span class="field__help">Mínimo 20 caracteres. No compartas datos sensibles.</span>
                        <?php if (isset($errores['mensaje'])): ?><span class="field__error"><?= e($errores['mensaje']) ?></span><?php endif; ?>
                    </div>

                    <div class="field field--full<?= isset($errores['acepta']) ? ' has-error' : '' ?>">
                        <label style="display:flex; align-items:flex-start; gap:9px; font-weight:600; line-height:1.5;">
                            <input type="checkbox" name="acepta" value="1" <?= $valores['acepta'] === '1' ? 'checked' : '' ?> style="margin-top:3px;">
                            <span>Autorizo el tratamiento de mis datos personales conforme a la política de privacidad de NexRoute.</span>
                        </label>
                        <?php if (isset($errores['acepta'])): ?><span class="field__error"><?= e($errores['acepta']) ?></span><?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">Enviar mensaje <?= icon('arrow-right') ?></button>
                    <span class="form-note">Tus datos se usan únicamente para responder a esta solicitud.</span>
                </div>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="contact-map">
            <iframe
                title="Ubicación de NexRoute en Quibdó, Chocó"
                src="https://www.openstreetmap.org/export/embed.html?bbox=-76.6813%2C5.6797%2C-76.6413%2C5.7097&amp;layer=mapnik&amp;marker=5.6947%2C-76.6613"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
