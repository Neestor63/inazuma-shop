<?php
declare(strict_types=1);

/** Escapa texto antes de imprimirlo en HTML. */
function e(string|int|float|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Traduce una clave al idioma elegido en preferencias. */
function t(string $clave): string
{
    static $textos = null;
    $textos ??= require RAIZ . '/src/idiomas/' . Preferencias::actual('idioma') . '.php';

    return $textos[$clave] ?? $clave;
}

function precio(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}

function bd(): PDO
{
    static $bd = null;

    return $bd ??= new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_NAME') ?: 'inazuma'),
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASSWORD') ?: '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}

function redirigir(string $ruta): never
{
    header("Location: $ruta");
    exit;
}

/** Corta la petición si no hay sesión iniciada. */
function exigir_sesion(): array
{
    return $_SESSION['usuario'] ?? redirigir('/login.php');
}

function token_csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

/** Devuelve true si la petición es un POST con un token válido. */
function es_envio_valido(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(token_csrf(), $token)) {
        http_response_code(403);
        exit('Petición no válida.');
    }

    return true;
}
