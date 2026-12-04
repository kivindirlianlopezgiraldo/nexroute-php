<?php
/**
 * Funciones compartidas del sitio NexRoute.
 *
 * Aquí se concentran la conexión a SQLite, el manejo de sesiones, la
 * protección CSRF, las funciones de formato y el cálculo de cotizaciones.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

// ---------------------------------------------------------------------------
// Sesión y utilidades de entorno
// ---------------------------------------------------------------------------

/**
 * Inicia la sesión una sola vez y configura cookies seguras cuando el sitio
 * se publica bajo HTTPS.
 */
function iniciar_sesion(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $seguro = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $seguro,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

/**
 * Construye una URL interna tomando como referencia la raíz del sitio.
 */
function url(string $ruta = ''): string
{
    $ruta = ltrim($ruta, '/');
    return BASE_URL . '/' . $ruta;
}

/**
 * Construye la URL de un recurso de la carpeta assets.
 */
function asset(string $ruta): string
{
    return url('assets/' . ltrim($ruta, '/'));
}

/**
 * Devuelve true cuando la página actual coincide con el archivo indicado.
 */
function pagina_activa(string $archivo): bool
{
    return basename($_SERVER['SCRIPT_NAME'] ?? '') === $archivo;
}

/**
 * Escapa texto para imprimirlo con seguridad dentro del HTML.
 */
function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirige a una ruta interna y detiene la ejecución.
 */
function redirigir(string $ruta): never
{
    header('Location: ' . url($ruta));
    exit;
}

// ---------------------------------------------------------------------------
// Autenticación del panel administrativo
// ---------------------------------------------------------------------------

/**
 * Indica si hay una sesión administrativa activa.
 */
function admin_autenticado(): bool
{
    iniciar_sesion();
    return !empty($_SESSION['admin_autenticado']);
}

/**
 * Devuelve el nombre del usuario administrativo conectado.
 */
function admin_usuario(): ?string
{
    iniciar_sesion();
    return $_SESSION['admin_usuario'] ?? null;
}

/**
 * Protege una página del panel: si no hay sesión, redirige al login.
 */
function requerir_admin(): void
{
    if (!admin_autenticado()) {
        flash('info', 'Inicia sesión para acceder al panel administrativo.');
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

// ---------------------------------------------------------------------------
// Mensajes flash
// ---------------------------------------------------------------------------

/**
 * Guarda un mensaje temporal para mostrarlo después de una redirección.
 */
function flash(string $tipo, string $mensaje): void
{
    iniciar_sesion();
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/**
 * Recupera y elimina los mensajes flash pendientes.
 *
 * @return array<int, array{tipo: string, mensaje: string}>
 */
function flashes(): array
{
    iniciar_sesion();
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

// ---------------------------------------------------------------------------
// Protección CSRF
// ---------------------------------------------------------------------------

/**
 * Genera (o reutiliza) el token CSRF de la sesión actual.
 */
function csrf_token(): string
{
    iniciar_sesion();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Devuelve el campo oculto que se incluye en los formularios.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Comprueba que el token recibido sea válido.
 */
function csrf_valido(?string $token): bool
{
    iniciar_sesion();
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

// ---------------------------------------------------------------------------
// Base de datos
// ---------------------------------------------------------------------------

/**
 * Devuelve una conexión PDO reutilizable y crea las tablas si no existen.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!is_dir(dirname(DB_RUTA))) {
        mkdir(dirname(DB_RUTA), 0775, true);
    }

    $pdo = new PDO('sqlite:' . DB_RUTA, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA journal_mode = WAL');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS mensajes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            email TEXT NOT NULL,
            telefono TEXT,
            asunto TEXT NOT NULL,
            mensaje TEXT NOT NULL,
            estado TEXT NOT NULL DEFAULT "nuevo",
            creado_en TEXT NOT NULL
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS cotizaciones (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            origen TEXT NOT NULL,
            destino TEXT NOT NULL,
            modalidad TEXT NOT NULL,
            peso REAL NOT NULL,
            precio INTEGER NOT NULL,
            dias TEXT NOT NULL,
            creado_en TEXT NOT NULL
        )'
    );

    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_mensajes_estado ON mensajes (estado, creado_en)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_cotizaciones_fecha ON cotizaciones (creado_en)');

    sembrar_demo($pdo);

    return $pdo;
}

/**
 * Inserta algunos registros de demostración la primera vez que se crea la
 * base de datos, para que el panel administrativo no aparezca vacío.
 */
function sembrar_demo(PDO $pdo): void
{
    $total = (int) $pdo->query('SELECT COUNT(*) FROM mensajes')->fetchColumn();
    if ($total > 0) {
        return;
    }

    $mensajes = [
        ['Carlos Andrés Rentería', 'carlos.renteria@example.com', '+57 300 555 1201', 'Cotización para carga refrigerada', 'Necesito mover 80 kg de productos refrigerados de Quibdó a Medellín. ¿Qué opciones tienen para esta semana?', 'nuevo', date('Y-m-d H:i:s', strtotime('-2 hours'))],
        ['Diana Marcela Palacios', 'diana.palacios@example.com', '+57 311 555 8842', 'Envío recurrente a Bogotá', 'Somos una tienda de artesanías y hacemos dos envíos semanales. Quisiera conocer las tarifas por volumen y la facturación.', 'leido', date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['Jorge Iván Mosquera', 'jorge.mosquera@example.com', '+57 315 555 4470', 'Consulta sobre rastreo', 'La guía NX-2026-001 aparece en tránsito. ¿Me pueden confirmar si llega mañana a Bogotá?', 'nuevo', date('Y-m-d H:i:s', strtotime('-3 days'))],
    ];

    $stmt = $pdo->prepare(
        'INSERT INTO mensajes (nombre, email, telefono, asunto, mensaje, estado, creado_en)
         VALUES (:nombre, :email, :telefono, :asunto, :mensaje, :estado, :creado_en)'
    );

    foreach ($mensajes as $fila) {
        $stmt->execute([
            ':nombre' => $fila[0],
            ':email' => $fila[1],
            ':telefono' => $fila[2],
            ':asunto' => $fila[3],
            ':mensaje' => $fila[4],
            ':estado' => $fila[5],
            ':creado_en' => $fila[6],
        ]);
    }

    $cotizaciones = [
        ['Quibdó', 'Bogotá', 'aereo', 18.0, 0, '1 a 2 días', date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['Quibdó', 'Medellín', 'terrestre', 42.0, 0, '2 a 3 días', date('Y-m-d H:i:s', strtotime('-2 days'))],
    ];

    $stmt = $pdo->prepare(
        'INSERT INTO cotizaciones (origen, destino, modalidad, peso, precio, dias, creado_en)
         VALUES (:origen, :destino, :modalidad, :peso, :precio, :dias, :creado_en)'
    );

    foreach ($cotizaciones as $fila) {
        $calculo = calcular_cotizacion($fila[0], $fila[1], $fila[3], $fila[2]);
        $stmt->execute([
            ':origen' => $fila[0],
            ':destino' => $fila[1],
            ':modalidad' => $fila[2],
            ':peso' => $fila[3],
            ':precio' => $calculo['total'],
            ':dias' => $calculo['dias_texto'],
            ':creado_en' => $fila[6],
        ]);
    }
}

// ---------------------------------------------------------------------------
// Formato y cálculo
// ---------------------------------------------------------------------------

/**
 * Formatea un valor monetario en pesos colombianos.
 */
function formato_cop(float|int $valor): string
{
    return '$' . number_format((float) $valor, 0, ',', '.') . ' COP';
}

/**
 * Formatea una fecha almacenada en formato SQL.
 */
function formato_fecha(?string $fecha): string
{
    if (!$fecha) {
        return '—';
    }
    $timestamp = strtotime($fecha);
    return $timestamp ? date('d/m/Y · H:i', $timestamp) : e($fecha);
}

/**
 * Calcula la tarifa estimada de un envío.
 *
 * La fórmula es demostrativa: parte de una base operativa, suma el costo por
 * distancia y el costo por peso, y agrega seguro y manejo. El resultado se
 * redondea a la centena más cercana para presentarlo al usuario.
 *
 * @return array{
 *   origen: string, destino: string, modalidad: string, peso: float,
 *   distancia: int, flete: int, seguro: int, manejo: int, total: int,
 *   dias_min: int, dias_max: int, dias_texto: string,
 *   tarifa_kg: int, nombre_modalidad: string
 * }
 */
function calcular_cotizacion(string $origen, string $destino, float $peso, string $modalidad): array
{
    if (!isset(CIUDADES[$origen], CIUDADES[$destino], MODALIDADES[$modalidad])) {
        throw new InvalidArgumentException('Los datos de la cotización no son válidos.');
    }

    if ($peso <= 0 || $peso > 5000) {
        throw new InvalidArgumentException('El peso debe estar entre 1 y 5.000 kg.');
    }

    $datosModalidad = MODALIDADES[$modalidad];
    $distancia = (int) abs(CIUDADES[$destino]['distancia'] - CIUDADES[$origen]['distancia']);

    // Para envíos dentro de la misma ciudad se toma un recorrido mínimo local.
    if ($distancia < 40) {
        $distancia = 40;
    }

    $baseOperativa = 25000;
    $costoDistancia = (int) round($distancia * 95);
    $costoPeso = (int) round($peso * $datosModalidad['tarifa_kg'] * $datosModalidad['factor']);
    $flete = $baseOperativa + $costoDistancia + $costoPeso;

    $seguro = (int) round($flete * 0.02);
    $manejo = 8000;
    $total = (int) (ceil(($flete + $seguro + $manejo) / 100) * 100);

    $diasMin = $datosModalidad['dias_min'];
    $diasMax = $datosModalidad['dias_max'];

    if ($distancia > 600 && $modalidad !== 'express') {
        $diasMin++;
        $diasMax++;
    }

    if ($peso > 100 && $modalidad !== 'express') {
        $diasMax++;
    }

    $diasTexto = $diasMin === $diasMax
        ? $diasMin . ' día' . ($diasMin === 1 ? '' : 's')
        : $diasMin . ' a ' . $diasMax . ' días';

    return [
        'origen' => $origen,
        'destino' => $destino,
        'modalidad' => $modalidad,
        'peso' => $peso,
        'distancia' => $distancia,
        'flete' => $flete,
        'seguro' => $seguro,
        'manejo' => $manejo,
        'total' => $total,
        'dias_min' => $diasMin,
        'dias_max' => $diasMax,
        'dias_texto' => $diasTexto,
        'tarifa_kg' => $datosModalidad['tarifa_kg'],
        'nombre_modalidad' => $datosModalidad['nombre'],
    ];
}

/**
 * Busca un envío de demostración por su número de guía.
 */
function buscar_envio(string $codigo): ?array
{
    $codigo = strtoupper(trim($codigo));
    return ENVIOS_DEMO[$codigo] ?? null;
}

/**
 * Devuelve la clase CSS que corresponde al estado de un envío o mensaje.
 */
function clase_estado(string $estado): string
{
    $estado = strtolower($estado);
    return match (true) {
        str_contains($estado, 'entregado') => 'badge--success',
        str_contains($estado, 'tránsito') => 'badge--info',
        str_contains($estado, 'pendiente') => 'badge--warning',
        str_contains($estado, 'nuevo') => 'badge--warning',
        str_contains($estado, 'leído'), str_contains($estado, 'leido') => 'badge--neutral',
        default => 'badge--neutral',
    };
}

/**
 * Devuelve el nombre legible de una modalidad.
 */
function nombre_modalidad(string $clave): string
{
    return MODALIDADES[$clave]['nombre'] ?? ucfirst($clave);
}

// ---------------------------------------------------------------------------
// Arranque de la sesión
// ---------------------------------------------------------------------------

// Se inicia aquí, antes de que cualquier página imprima HTML, para que las
// cookies de sesión y los tokens CSRF funcionen correctamente.
iniciar_sesion();
