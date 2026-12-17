# Inazuma Shop

Tienda de videojuegos ambientada en Inazuma Eleven. Nació como proyecto de segundo trimestre de DAW y la he revisado después de terminar el curso.

![Tienda Inazuma](docs/tienda.png)

## Qué hace

- Inicio de sesión con usuarios guardados en la base de datos.
- Catálogo con valoraciones por estrellas que se envían con `fetch`, sin recargar la página.
- Carrito en JavaScript con clases y módulos ES, guardado en `localStorage`.
- Lista de deseos y preferencias (idioma, tema y tipografía) en cookies.
- Lotes para clubes con descuento por volumen.

## Tecnologías

PHP 8.3, MariaDB con PDO, JavaScript, CSS y Docker. Las pruebas usan Playwright y se ejecutan en GitHub Actions.

## Cómo arrancarlo

Necesitas Docker.

```bash
docker compose up -d --build
docker compose exec web php bin/crear-demo.php
```

Abre <http://localhost:8080> y entra con el usuario `jugador` o `capitan`. La contraseña de prueba es `demo-inazuma`.

## Estructura

| Carpeta | Contenido |
| --- | --- |
| `public/` | Páginas, API de valoraciones y archivos estáticos |
| `src/` | Clases PHP y traducciones |
| `plantillas/` | Cabecera y pie comunes |
| `database/` | Tablas y catálogo inicial |
| `tests/` | Pruebas de extremo a extremo |

## Limitaciones

No hay proceso de pago: el carrito termina en el resumen.

## Aviso

Proyecto académico sin fines comerciales. Inazuma Eleven y sus carátulas pertenecen a LEVEL-5.
