<?php
declare(strict_types=1);

// Recibe { id, estrellas } en JSON y devuelve la nueva media del producto.

require __DIR__ . '/../../src/arranque.php';

header('Content-Type: application/json');

function responder(int $codigo, array $datos): never
{
    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

if (!isset($_SESSION['usuario'])) {
    responder(401, ['error' => 'Sesión no iniciada']);
}
if (!es_envio_valido()) {
    responder(405, ['error' => 'Método no permitido']);
}

$datos = json_decode((string) file_get_contents('php://input'), true);
$id = $datos['id'] ?? null;
$estrellas = $datos['estrellas'] ?? null;
$catalogo = new Catalogo(bd());

if (!is_int($id) || !is_int($estrellas) || $estrellas < 1 || $estrellas > 5 || !isset($catalogo->todos()[$id])) {
    responder(422, ['error' => 'Datos no válidos']);
}

$catalogo->valorar($id, (int) $_SESSION['usuario']['id'], $estrellas);
$producto = $catalogo->todos()[$id];
responder(200, ['media' => (float) $producto['media'], 'votos' => (int) $producto['votos']]);
