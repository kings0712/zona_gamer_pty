CREATE DATABASE IF NOT EXISTS zonagamer;

USE zonagamer;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    imagen VARCHAR(255),
    categoria VARCHAR(100),
    stock INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    total DECIMAL(10, 2),
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente', 'completado', 'cancelado') DEFAULT 'pendiente',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Añadir tabla de carrito persistente
CREATE TABLE carrito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    producto_id INT,
    cantidad INT DEFAULT 1,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Tabla de productos en pedidos
CREATE TABLE pedido_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT,
    producto_id INT,
    cantidad INT DEFAULT 1,
    precio_unitario DECIMAL(10, 2),
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Insertar productos (como antes)
INSERT INTO productos (nombre, descripcion, precio, imagen, categoria, stock) VALUES
('God of War: Ragnarök', 'Juego de acción y aventura épico para PS5.', 59.99, 'imagenes/god-of-war-ragnarok.jpg', 'Videojuegos', 50),
('PlayStation 5', 'Consola de última generación con SSD ultrarrápido.', 499.99, 'imagenes/playstation-5.jpg', 'Consolas', 20),
('Mario Odyssey', 'Aventura en 3D con el sombrero de Cappy. Disponible en Nintendo Switch.', 49.99, 'imagenes/mario-odyssey.jpg', 'Videojuegos', 30),
('Elden Ring', 'Juego de rol de mundo abierto creado por FromSoftware y George R.R. Martin.', 59.99, 'imagenes/elden-ring.jpg', 'Videojuegos', 40),
('Halo Infinite', 'La nueva entrega de la icónica saga de disparos en primera persona.', 59.99, 'imagenes/halo-infinite.jpg', 'Videojuegos', 35),
('Spider-Man: Miles Morales', 'Juego de acción y aventura con el nuevo Spider-Man.', 49.99, 'imagenes/spider-man-miles-morales.jpg', 'Videojuegos', 45),
('FIFA 23', 'Simulador de fútbol definitivo con nuevos modos y jugadores.', 59.99, 'imagenes/fifa-23.jpg', 'Videojuegos', 60),
('Cyberpunk 2077', 'Juego de rol futurista ambientado en Night City.', 39.99, 'imagenes/cyberpunk-2077.jpg', 'Videojuegos', 25),
('Assassin\'s Creed Valhalla', 'Aventura vikinga en el mundo de Assassin\'s Creed.', 49.99, 'imagenes/assassins-creed-valhalla.jpg', 'Videojuegos', 40),
('Forza Horizon 5', 'Carrera de autos en un mundo abierto inspirado en México.', 59.99, 'imagenes/forza-horizon-5.jpg', 'Videojuegos', 30),
('Zelda: Breath of the Wild', 'Aventura épica en el mundo de Hyrule.', 59.99, 'imagenes/zelda-breath-of-the-wild.jpg', 'Videojuegos', 20),
('Demon\'s Souls Remake', 'Remake del clásico de PS5 con gráficos espectaculares.', 59.99, 'imagenes/demons-souls-remake.jpg', 'Videojuegos', 15),
('Resident Evil Village', 'Juego de terror en primera persona con nuevos enemigos.', 49.99, 'imagenes/resident-evil-village.jpg', 'Videojuegos', 35),
('Horizon Forbidden West', 'Aventura postapocalíptica con máquinas gigantes.', 59.99, 'imagenes/horizon-forbidden-west.jpg', 'Videojuegos', 25),
('Grand Theft Auto V', 'Juego de mundo abierto en la ciudad de Los Santos.', 29.99, 'imagenes/grand-theft-auto-v.jpg', 'Videojuegos', 100),
('Fallout 76', 'Juego de rol en un mundo postnuclear.', 39.99, 'imagenes/fallout-76.jpg', 'Videojuegos', 30),
('Battlefield 2042', 'Juego de guerra multijugador en un mundo futurista.', 59.99, 'imagenes/battlefield-2042.jpg', 'Videojuegos', 20),
('Watch Dogs Legion', 'Hackea la ciudad de Londres en esta entrega de Watch Dogs.', 49.99, 'imagenes/watch-dogs-legion.jpg', 'Videojuegos', 25),
('Death Stranding', 'Juego de aventura con temáticas únicas y profundas.', 49.99, 'imagenes/death-stranding.jpg', 'Videojuegos', 15),
('Red Dead Redemption 2', 'Western épico en el viejo oeste americano.', 39.99, 'imagenes/red-dead-redemption-2.jpg', 'Videojuegos', 10),
('Uncharted: Legacy of Thieves Collection', 'Colección de los juegos de Uncharted remasterizados.', 49.99, 'imagenes/uncharted-legacy-of-thieves-collection.jpg', 'Videojuegos', 20),
('Minecraft', 'Juego de construcción y supervivencia sin límites.', 24.99, 'imagenes/minecraft.jpg', 'Videojuegos', 100),
('Five Nights at Freddy\'s: Security Breach', 'Juego de terror en un mundo animatrónico.', 49.99, 'imagenes/five-nights-at-freddys-security-breach.jpg', 'Videojuegos', 30),
('Hades', 'Juego de combate en el inframundo griego.', 24.99, 'imagenes/hades.jpg', 'Videojuegos', 40),
('Super Smash Bros. Ultimate', 'Juego de peleas con personajes icónicos.', 59.99, 'imagenes/super-smash-bros-ultimate.jpg', 'Videojuegos', 25),
('Xbox Series S', 'Consola de próxima generación con gráficos potentes.', 299.99, 'imagenes/xbox-series-s.jpg', 'Consolas', 15),
('Nintendo Switch', 'Consola híbrida para jugar en casa o en movimiento.', 299.99, 'imagenes/nintendo-switch.jpg', 'Consolas', 20);