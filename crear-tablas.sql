-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255),
    stock INT DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    cliente_nombre VARCHAR(255) NOT NULL,
    cliente_email VARCHAR(255) NOT NULL,
    cliente_telefono VARCHAR(50) NOT NULL,
    cliente_direccion TEXT,
    estado ENUM('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    metodo_pago VARCHAR(50) DEFAULT 'efectivo',
    observaciones TEXT,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de productos del pedido
CREATE TABLE IF NOT EXISTS pedido_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE RESTRICT
);

-- Insertar productos de ejemplo
INSERT INTO productos (nombre, descripcion, precio, imagen, stock) VALUES
('Guitarra Eléctrica', 'Guitarra eléctrica de 6 cuerdas con amplificador incluido', 45000.00, 'https://via.placeholder.com/300x200?text=Guitarra', 5),
('Micrófono USB', 'Micrófono profesional USB para grabación', 8500.00, 'https://via.placeholder.com/300x200?text=Micrófono', 10),
('Pedal de Efectos', 'Pedal de efectos para guitarra eléctrica', 12000.00, 'https://via.placeholder.com/300x200?text=Pedal', 8),
('Cable Jack', 'Cable jack profesional de 3 metros', 2500.00, 'https://via.placeholder.com/300x200?text=Cable', 20),
('Amplificador', 'Amplificador de 50W para guitarra', 35000.00, 'https://via.placeholder.com/300x200?text=Amplificador', 3),
('Auriculares', 'Auriculares profesionales cerrados', 18000.00, 'https://via.placeholder.com/300x200?text=Auriculares', 7),
('Interface de Audio', 'Interface de audio USB 2 entradas', 22000.00, 'https://via.placeholder.com/300x200?text=Interface', 4),
('Batería Electrónica', 'Batería electrónica de 5 piezas', 65000.00, 'https://via.placeholder.com/300x200?text=Batería', 2),
('Teclado MIDI', 'Teclado MIDI de 61 teclas', 28000.00, 'https://via.placeholder.com/300x200?text=Teclado', 6),
('Sampler', 'Sampler de 16 pads profesionales', 42000.00, 'https://via.placeholder.com/300x200?text=Sampler', 3);
