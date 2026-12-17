<?php
declare(strict_types=1);

final class Catalogo
{
    public function __construct(private PDO $bd)
    {
    }

    /** Productos con la media de sus valoraciones, indexados por id. */
    public function todos(): array
    {
        $filas = $this->bd->query(
            'SELECT p.id, p.nombre, p.precio, p.plataforma, p.imagen,
                    ROUND(AVG(v.estrellas), 1) AS media, COUNT(v.estrellas) AS votos
               FROM productos p
               LEFT JOIN valoraciones v ON v.id_producto = p.id
              GROUP BY p.id, p.nombre, p.precio, p.plataforma, p.imagen
              ORDER BY p.id'
        )->fetchAll();

        return array_column($filas, null, 'id');
    }

    /** Guarda el voto del usuario, o lo actualiza si ya había votado. */
    public function valorar(int $idProducto, int $idUsuario, int $estrellas): void
    {
        $this->bd->prepare(
            'INSERT INTO valoraciones (id_producto, id_usuario, estrellas) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE estrellas = VALUES(estrellas)'
        )->execute([$idProducto, $idUsuario, $estrellas]);
    }
}
