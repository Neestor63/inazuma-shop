<?php
declare(strict_types=1);

/** Lista de deseos: ids de productos guardados en una cookie JSON. */
final class ListaDeseos
{
    private const COOKIE = 'deseos';

    /** @return int[] */
    public static function ids(): array
    {
        $ids = json_decode($_COOKIE[self::COOKIE] ?? '[]', true);

        return is_array($ids) ? array_values(array_unique(array_filter($ids, 'is_int'))) : [];
    }

    /** Añade el producto si no estaba, o lo quita si ya estaba. */
    public static function alternar(int $id): void
    {
        $ids = self::ids();
        $nuevos = in_array($id, $ids, true) ? array_values(array_diff($ids, [$id])) : [...$ids, $id];
        setcookie(self::COOKIE, json_encode($nuevos), Preferencias::opcionesCookie());
    }
}
