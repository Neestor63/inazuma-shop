<?php
declare(strict_types=1);

/** Pedido de varias unidades de un mismo juego, con descuento por volumen. */
final class Lote
{
    /** Unidades mínimas => descuento. De mayor a menor. */
    private const DESCUENTOS = [20 => 0.15, 10 => 0.10, 5 => 0.05];
    public const MAXIMO = 100;

    public function __construct(
        public readonly string $juego,
        public readonly float $precio,
        public readonly int $cantidad
    ) {
        if ($cantidad < 1 || $cantidad > self::MAXIMO) {
            throw new InvalidArgumentException('Cantidad fuera de rango.');
        }
    }

    public function descuento(): float
    {
        foreach (self::DESCUENTOS as $minimo => $descuento) {
            if ($this->cantidad >= $minimo) {
                return $descuento;
            }
        }

        return 0.0;
    }

    public function importe(): float
    {
        return round($this->precio * $this->cantidad * (1 - $this->descuento()), 2);
    }
}
