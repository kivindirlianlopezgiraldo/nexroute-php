<?php
/**
 * Inicio de sesión del panel administrativo.
 *
 * Valida el usuario y la contraseña contra el hash guardado en config.php.
 * Aplica un límite sencillo de intentos por sesión y regenera el identificador
 * de sesión al autenticar.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/icons.php';

iniciar_sesion();

if (admin_autenticado()) {
    header('Location: ' . url('admin/index.php'));
    exit;
}

$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');
    $intentos = (int) ($_SESSION['admin_intentos'] ?? 0);

    if (!csrf_valido((string) ($_POST['csrf'] ?? ''))) {
        $error = 'La sesión expiró. Recarga la página e intenta de nuevo.';
    } elseif ($intentos >= 5) {
        $error = 'Demasiados intentos fallidos. Cierra el navegador y vuelve a intentarlo.';
    } elseif ($usuario === '' || $clave === '') {
        $error = 'Escribe el usuario y la contraseña.';
    } elseif (hash_equals(ADMIN_USUARIO, $usuario) && password_verify($clave, ADMIN_CLAVE_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_autenticado'] = true;
        $_SESSION['admin_usuario'] = $usuario;
        $_SESSION['admin_intentos'] = 0;
        unset($_SESSION['csrf']);
        flash('success', 'Bienvenido de nuevo, ' . ucfirst($usuario) . '.');
        header('Location: ' . url('admin/index.php'));
        exit;
    } else {
        $_SESSION['admin_intentos'] = $intentos + 1;
        $error = 'Usuario o contraseña incorrectos.';
    }
}

$mensajesFlash = flashes();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Acceso administrativo · NexRoute</title>
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body>
<div class="admin-login">
    <section class="admin-login__visual">
        <div>
            <span class="admin-login__badge"><?= icon('lock') ?> Acceso restringido</span>
            <h1>La operación de <span>NexRoute</span> en un solo lugar.</h1>
            <p>Gestiona las solicitudes del formulario público y revisa el historial de cotizaciones generadas desde el componente frontend.</p>
        </div>
        <p class="admin-login__footer">© <?= e(SITE['anio']) ?> NexRoute Multi-Modal · Quibdó, Chocó</p>
    </section>

    <section class="admin-login__form-wrap">
        <div class="admin-login__form">
            <a class="brand" href="<?= e(url('index.php')) ?>">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 44 44" fill="none">
                        <rect width="44" height="44" rx="13" fill="url(#loginBrand)"/>
                        <path d="M11 30V14l11 9 11-9v16" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="11" cy="14" r="3.2" fill="#f7b733"/>
                        <circle cx="33" cy="14" r="3.2" fill="#f7b733"/>
                        <defs>
                            <linearGradient id="loginBrand" x1="0" y1="0" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#0c8f8f"/>
                                <stop offset="1" stop-color="#075a6b"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </span>
                <span class="brand__text"><strong>NexRoute</strong><small>Multi-Modal</small></span>
            </a>

            <h2>Iniciar sesión</h2>
            <p>Ingresa con las credenciales de administrador para continuar.</p>

            <?php if ($error !== ''): ?>
                <div class="admin-alert admin-alert--error" role="alert" style="margin-top:18px;">
                    <?= icon('alert') ?><span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <?php foreach ($mensajesFlash as $mensaje): ?>
                <div class="admin-alert admin-alert--<?= $mensaje['tipo'] === 'success' ? 'success' : 'info' ?>" role="status" style="margin-top:18px;">
                    <?= icon('check-circle') ?><span><?= e($mensaje['mensaje']) ?></span>
                </div>
            <?php endforeach; ?>

            <form method="post" action="<?= e(url('admin/login.php')) ?>" autocomplete="off">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="usuario">Usuario</label>
                        <input class="input" type="text" id="usuario" name="usuario" value="<?= e($usuario) ?>" autocomplete="username" required>
                    </div>
                    <div class="field">
                        <label for="clave">Contraseña</label>
                        <input class="input" type="password" id="clave" name="clave" autocomplete="current-password" required>
                    </div>
                </div>

                <div class="form-actions" style="margin-top:20px;">
                    <button class="btn btn--primary btn--block" type="submit">
                        <?= icon('lock') ?> Entrar al panel
                    </button>
                </div>
            </form>

            <div class="admin-login__help">
                <strong>Credenciales de demostración</strong><br>
                Usuario: <strong>admin</strong><br>
                Contraseña: <strong>NexRoute2026*</strong>
            </div>

            <a class="admin-login__back" href="<?= e(url('index.php')) ?>">
                <?= icon('arrow-right') ?> Volver al sitio público
            </a>
        </div>
    </section>
</div>
</body>
</html>
