-- 2. Tabla de Usuarios (Core del Sistema)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'local', 'cliente') DEFAULT 'cliente',
    avatar VARCHAR(255) DEFAULT 'default.png',
    puntos_acumulados INT DEFAULT 0,
    telefono VARCHAR(20),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabla de Categorías (Gestionadas por Admin)
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    icono VARCHAR(50) DEFAULT 'fas fa-tag'
) ENGINE=InnoDB;

-- 4. Tabla de Locales/Puestos (Identidad del Feriante)
CREATE TABLE locales_puestos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre_fantasia VARCHAR(100),
    descripcion_corta TEXT,
    logo VARCHAR(255) DEFAULT 'puesto_default.png',
    lat DECIMAL(10, 8),
    lng DECIMAL(11, 8),
    telefono_contacto VARCHAR(20),
    horarios_json JSON, -- Almacena el horario semanal
    reputacion ENUM('bronce', 'plata', 'oro') DEFAULT 'bronce',
    vistas_totales INT DEFAULT 0,
    abierto TINYINT(1) DEFAULT 1,
    completado_onboarding TINYINT(1) DEFAULT 0,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Tabla de Productos (Inventario)
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_puesto INT NOT NULL,
    id_categoria INT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    imagen VARCHAR(255) DEFAULT 'prod_default.png',
    vistas INT DEFAULT 0,
    likes INT DEFAULT 0,
    FOREIGN KEY (id_puesto) REFERENCES locales_puestos(id) ON DELETE CASCADE,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 6. Tabla de Pedidos (Transacciones y Seguridad)
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    id_puesto INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    token_seguridad VARCHAR(6) NOT NULL, -- Token de validación cliente-feriante
    estado ENUM('pendiente', 'entregado', 'cancelado') DEFAULT 'pendiente',
    lat DECIMAL(10, 8), -- Ubicación de entrega exacta
    lng DECIMAL(11, 8),
    direccion_anotaciones TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (id_puesto) REFERENCES locales_puestos(id)
) ENGINE=InnoDB;

-- 7. Sistema Social: Muro de Actividad (Feed)
CREATE TABLE social_feed (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_accion ENUM('compra', 'nuevo_producto', 'anuncio_admin', 'nuevo_seguidor') NOT NULL,
    usuario_id INT, -- Quién realizó la acción
    referencia_id INT, -- ID del producto o local relacionado
    texto_personalizado TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Sistema Social: Seguidores
CREATE TABLE seguidores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    local_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (usuario_id, local_id)
) ENGINE=InnoDB;

-- 9. Smart Data: Auditoría de Vistas (Analytics)
CREATE TABLE visitas_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,
    tipo_item ENUM('producto', 'local', 'pagina') NOT NULL,
    item_id INT NOT NULL,
    ip VARCHAR(45),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 10. Smart Data: Mapa de Calor (Ubicaciones de Clics)
CREATE TABLE mapa_calor_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    lat DECIMAL(10, 8),
    lng DECIMAL(11, 8),
    pagina VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 11. Smart Data: Interacciones Directas (Conversión)
CREATE TABLE interacciones_locales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    local_id INT NOT NULL,
    usuario_id INT,
    canal ENUM('whatsapp', 'instagram', 'telefono') NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 12. Mensajería Interna (Soporte y Avisos)
CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    remitente_id INT NOT NULL, -- 0 si es sistema/admin
    destinatario_id INT NOT NULL,
    asunto VARCHAR(100),
    mensaje TEXT,
    tipo_destino ENUM('individual', 'locales', 'todos') DEFAULT 'individual',
    leido TINYINT(1) DEFAULT 0,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 13. CMS: Páginas Estáticas (Gestionadas por Admin)
CREATE TABLE paginas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    contenido LONGTEXT,
    en_menu TINYINT(1) DEFAULT 1,
    orden INT DEFAULT 0
) ENGINE=InnoDB;

-- 14. Datos Iniciales de Prueba (Seeds)
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Administrador', 'admin@feriapro.com', '$2y$10$7rlsZ6Z6Z6Z6Z6Z6Z6Z6Z6O', 'admin'); -- Pass: admin (cambiar luego)

INSERT INTO categorias (nombre, icono) VALUES 
('Verdulería', 'fas fa-leaf'),
('Panadería', 'fas fa-bread-slice'),
('Artesanías', 'fas fa-cut'),
('Comidas', 'fas fa-hamburger');

INSERT INTO paginas (titulo, slug, contenido) VALUES 
('Quiénes Somos', 'nosotros', 'Somos la feria más grande de Trelew...'),
('Reglamento', 'reglamento', 'Reglas para feriantes y clientes...');