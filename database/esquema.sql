SET NAMES utf8mb4;

CREATE TABLE productos (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    precio     DECIMAL(8, 2) NOT NULL,
    plataforma VARCHAR(40) NOT NULL,
    imagen     VARCHAR(60) NOT NULL
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE usuarios (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol        ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente'
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE valoraciones (
    id_producto INT UNSIGNED NOT NULL,
    id_usuario  INT UNSIGNED NOT NULL,
    estrellas   TINYINT UNSIGNED NOT NULL CHECK (estrellas BETWEEN 1 AND 5),
    PRIMARY KEY (id_producto, id_usuario),
    FOREIGN KEY (id_producto) REFERENCES productos (id) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios (id) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4;

INSERT INTO productos (nombre, precio, plataforma, imagen) VALUES
    ('Inazuma Eleven', 90.00, 'Nintendo DS', 'eleven-1.jpg'),
    ('Inazuma Eleven 2', 15.99, 'Nintendo DS', 'eleven-2.jpg'),
    ('Inazuma Eleven 3', 20.99, 'Nintendo 3DS', 'eleven-3.webp'),
    ('Inazuma Eleven GO', 25.99, 'Nintendo 3DS', 'go.webp'),
    ('Inazuma Eleven GO Chrono Stones', 30.99, 'Nintendo 3DS', 'go-chrono.jpg'),
    ('Inazuma Eleven Strikers', 35.99, 'Wii', 'strikers.jpg'),
    ('Inazuma Eleven: Victory Road', 70.00, 'Nintendo Switch', 'victory-road.jpg');
