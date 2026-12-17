<?php
declare(strict_types=1);

/** Preferencias del visitante, guardadas en cookies durante 30 días. */
final class Preferencias
{
    /** Valores admitidos; el primero es el predeterminado. */
    private const OPCIONES = [
        'idioma' => ['es', 'en'],
        'tema' => ['claro', 'oscuro'],
        'fuente' => ['normal', 'inazuma'],
    ];

    public static function actual(string $nombre): string
    {
        $valor = $_COOKIE[$nombre] ?? '';

        return in_array($valor, self::OPCIONES[$nombre], true) ? $valor : self::OPCIONES[$nombre][0];
    }

    public static function guardar(array $datos): void
    {
        foreach (self::OPCIONES as $nombre => $validos) {
            if (in_array($datos[$nombre] ?? null, $validos, true)) {
                setcookie($nombre, $datos[$nombre], self::opcionesCookie());
            }
        }
    }

    public static function opcionesCookie(): array
    {
        return ['expires' => time() + 30 * 86400, 'path' => '/', 'samesite' => 'Lax', 'httponly' => true];
    }
}
