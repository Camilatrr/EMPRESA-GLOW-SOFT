CREATE DATABASE IF NOT EXISTS dermatologia_db;
USE dermatologia_db;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    correo VARCHAR(100) UNIQUE,
    telefono VARCHAR(20),
    cargo VARCHAR(50),
    usuario VARCHAR(50) UNIQUE,
    biografia TEXT,
    foto VARCHAR(255),
    password VARCHAR(255),
    tema ENUM('claro','oscuro') DEFAULT 'claro',
    idioma VARCHAR(20) DEFAULT 'es',
    notificaciones TINYINT(1) DEFAULT 1
);

INSERT INTO admins (nombre, correo, telefono, cargo, usuario, biografia, foto, password)
VALUES ('Administrador', 'admin@derma.com', '3000000000', 'Administrador General', 'admin', 'Panel principal del sistema', '', '$2y$10$examplehash');

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(120) NOT NULL,
    correo VARCHAR(120) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    tipo_piel ENUM('Grasa','Mixta','Sensible','Seca','Normal') DEFAULT 'Normal',
    estado ENUM('Activo','Bloqueado','Inactivo') DEFAULT 'Activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nombre_completo, correo, telefono, tipo_piel, estado) VALUES
('María López','maria@email.com','3001111111','Mixta','Activo'),
('Carlos Gómez','carlos@email.com','3002222222','Grasa','Activo'),
('Ana Torres','ana@email.com','3003333333','Sensible','Bloqueado'),
('Laura Rojas','laura@email.com','3004444444','Seca','Activo');

CREATE TABLE scans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    tipo_piel_detectado VARCHAR(50),
    problemas_detectados TEXT,
    diagnostico_generado TEXT,
    estado_analisis ENUM('Completado','Error','Pendiente') DEFAULT 'Pendiente',
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO scans (user_id, tipo_piel_detectado, problemas_detectados, diagnostico_generado, estado_analisis) VALUES
(1,'Mixta','Poros dilatados, resequedad','Rutina hidratante ligera + niacinamida','Completado'),
(2,'Grasa','Acné, brillo excesivo','Limpiador suave + salicílico','Completado'),
(3,'Sensible','Enrojecimiento','Rutina calmante sin fragancia','Pendiente');

CREATE TABLE diagnostics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    scan_id INT NULL,
    tipo_piel VARCHAR(50),
    problemas_detectados TEXT,
    severidad ENUM('Leve','Moderado','Alto') DEFAULT 'Leve',
    genero_compra TINYINT(1) DEFAULT 0,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (scan_id) REFERENCES scans(id) ON DELETE SET NULL
);

INSERT INTO diagnostics (user_id, scan_id, tipo_piel, problemas_detectados, severidad, genero_compra) VALUES
(1,1,'Mixta','Poros dilatados, resequedad','Moderado',1),
(2,2,'Grasa','Acné, brillo excesivo','Alto',1),
(3,3,'Sensible','Enrojecimiento','Leve',0);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120),
    descripcion TEXT,
    marca VARCHAR(80),
    categoria VARCHAR(80),
    precio DECIMAL(10,2),
    stock INT DEFAULT 0,
    imagen VARCHAR(255),
    ingredientes_clave TEXT,
    tipo_piel_recomendado VARCHAR(100),
    problema_trata VARCHAR(100),
    modo_uso TEXT,
    estado ENUM('Activo','Agotado','Oculto') DEFAULT 'Activo',
    recomendado TINYINT(1) DEFAULT 0
);

INSERT INTO products (nombre, descripcion, marca, categoria, precio, stock, imagen, ingredientes_clave, tipo_piel_recomendado, problema_trata, modo_uso, estado, recomendado) VALUES
('Gel Limpiador Suave','Limpieza diaria dermatológica','DermaCare','Limpiadores',45000,12,'https://via.placeholder.com/60','Niacinamida','Mixta, Grasa','Acné','Usar mañana y noche','Activo',1),
('Sérum Antimanchas','Ayuda a reducir manchas','SkinLab','Sérums',78000,4,'https://via.placeholder.com/60','Vitamina C','Normal, Seca','Manchas','Aplicar de noche','Activo',1),
('Protector Solar SPF50','Protección de amplio espectro','SunMed','Protectores solares',62000,0,'https://via.placeholder.com/60','Filtros UV','Todo tipo','Sensibilidad','Aplicar cada 3 horas','Agotado',0);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    total_pagado DECIMAL(10,2),
    metodo_pago VARCHAR(50),
    estado ENUM('Pendiente','Pagado','En preparación','Enviado','Entregado','Cancelado') DEFAULT 'Pendiente',
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO orders (user_id, total_pagado, metodo_pago, estado) VALUES
(1,123000,'Tarjeta','Entregado'),
(2,78000,'PSE','Pagado'),
(4,62000,'Efectivo','Pendiente');

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT NULL,
    cantidad INT,
    precio_unitario DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

INSERT INTO order_items (order_id, product_id, cantidad, precio_unitario) VALUES
(1,1,1,45000),(1,2,1,78000),(2,2,1,78000),(3,3,1,62000);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    tipo ENUM('Producto','Escaner','Plataforma') DEFAULT 'Producto',
    referencia_id INT NULL,
    calificacion INT,
    comentario TEXT,
    leida TINYINT(1) DEFAULT 0,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO reviews (user_id, tipo, referencia_id, calificacion, comentario, leida) VALUES
(1,'Producto',1,5,'Excelente producto para mi piel.',1),
(2,'Escaner',NULL,4,'Muy útil, aunque podría ser más rápido.',0),
(3,'Plataforma',NULL,2,'La experiencia fue confusa en algunas partes.',0);
