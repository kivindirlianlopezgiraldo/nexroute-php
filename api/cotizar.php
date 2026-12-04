<?php
/**
 * API de cotización.
 *
 * Recibe los datos del componente frontend, valida el token CSRF, calcula la
 * tarifa y registra la solicitud en SQLite. Responde siempre en JSON.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

/**
 * Envía una respuesta JSON y termina la ejecución.
 *
 * @param array<string, mixed> $datos
 */
function responder(array $datos, int $estado = 200): never
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    responder(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);
}

$token = isset($_POST['csrf']) ? (string) $_POST['csrf'] : '';
if (!csrf_valido($token)) {
    responder(['ok' => false, 'mensaje' => 'La sesión expiró. Recarga la página e intenta de nuevo.'], 419);
}

$origen = trim((string) ($_POST['origen'] ?? ''));
$destino = trim((string) ($_POST['destino'] ?? ''));
$modalidad = trim((string) ($_POST['modalidad'] ?? ''));
$pesoCrudo = trim((string) ($_POST['peso'] ?? ''));

if ($origen === '' || $destino === '' || $modalidad === '' || $pesoCrudo === '') {
    responder(['ok' => false, 'mensaje' => 'Completa todos los campos para calcular la cotización.'], 422);
}

if (!isset(CIUDADES[$origen], CIUDADES[$destino], MODALIDADES[$modalidad])) {
    responder(['ok' => false, 'mensaje' => 'La ciudad o la modalidad seleccionada no es válida.'], 422);
}

if (!is_numeric($pesoCrudo)) {
    responder(['ok' => false, 'mensaje' => 'El peso debe expresarse en números.'], 422);
}

$peso = (float) $pesoCrudo;

if ($peso < 1 || $peso > 5000) {
    responder(['ok' => false, 'mensaje' => 'El peso debe estar entre 1 y 5.000 kg.'], 422);
}

try {
    $cotizacion = calcular_cotizacion($origen, $destino, $peso, $modalidad);

    $stmt = db()->prepare(
        'INSERT INTO cotizaciones (origen, destino, modalidad, peso, precio, dias, creado_en)
         VALUES (:origen, :destino, :modalidad, :peso, :precio, :dias, :creado_en)'
    );
    $stmt->execute([
        ':origen' => $origen,
        ':destino' => $destino,
        ':modalidad' => $modalidad,
        ':peso' => $peso,
        ':precio' => $cotizacion['total'],
        ':dias' => $cotizacion['dias_texto'],
        ':creado_en' => date('Y-m-d H:i:s'),
    ]);

    responder(['ok' => true, 'cotizacion' => $cotizacion]);
} catch (InvalidArgumentException $excepcion) {
    responder(['ok' => false, 'mensaje' => $excepcion->getMessage()], 422);
} catch (Throwable $excepcion) {
    error_log('Error en cotización: ' . $excepcion->getMessage());
    responder(['ok' => false, 'mensaje' => 'No fue posible guardar la cotización. Intenta más tarde.'], 500);
}
