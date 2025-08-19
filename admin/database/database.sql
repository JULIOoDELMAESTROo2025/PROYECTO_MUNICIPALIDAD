-- Base de datos para el sistema administrativo de la Municipalidad de Lambayeque
-- Ejecutar en phpMyAdmin

CREATE DATABASE IF NOT EXISTS municipalidad_admin;
USE municipalidad_admin;

-- Tabla de administradores
CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('super_admin', 'admin', 'moderador') DEFAULT 'admin',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso TIMESTAMP NULL,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de trámites de mesa de partes
CREATE TABLE tramites_mesa_partes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_expediente VARCHAR(20) UNIQUE NOT NULL,
    tipo_documento ENUM('Carta', 'Oficio', 'Memorándum', 'Resolución') NOT NULL,
    asunto VARCHAR(255) NOT NULL,
    remitente VARCHAR(100) NOT NULL,
    email_remitente VARCHAR(100),
    descripcion TEXT,
    archivo_adjunto VARCHAR(255),
    estado ENUM('Pendiente', 'En Proceso', 'Resuelto', 'Rechazado') DEFAULT 'Pendiente',
    fecha_ingreso TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    observaciones TEXT,
    admin_asignado INT,
    FOREIGN KEY (admin_asignado) REFERENCES administradores(id)
);

-- Tabla de seguimiento de trámites
CREATE TABLE seguimiento_tramites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tramite_id INT NOT NULL,
    estado_anterior VARCHAR(50),
    estado_nuevo VARCHAR(50),
    comentario TEXT,
    admin_id INT,
    fecha_cambio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tramite_id) REFERENCES tramites_mesa_partes(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES administradores(id)
);

-- Tabla de contactos/mensajes
CREATE TABLE mensajes_contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    telefono VARCHAR(20),
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    leido BOOLEAN DEFAULT FALSE,
    respondido BOOLEAN DEFAULT FALSE,
    respuesta TEXT,
    admin_respuesta INT,
    fecha_respuesta TIMESTAMP NULL,
    FOREIGN KEY (admin_respuesta) REFERENCES administradores(id)
);

-- Tabla de noticias
CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    imagen VARCHAR(255),
    enlace_externo VARCHAR(500),
    activa BOOLEAN DEFAULT TRUE,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    admin_autor INT,
    FOREIGN KEY (admin_autor) REFERENCES administradores(id)
);

-- Tabla de estadísticas del sitio
CREATE TABLE estadisticas_sitio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pagina VARCHAR(100) NOT NULL,
    visitas INT DEFAULT 0,
    fecha DATE DEFAULT (CURRENT_DATE),
    UNIQUE KEY unique_pagina_fecha (pagina, fecha)
);

-- Tabla de configuración del sitio
CREATE TABLE configuracion_sitio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion VARCHAR(255),
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar administrador por defecto
INSERT INTO administradores (nombre, email, password, rol) VALUES 
('Administrador Principal', 'admin@munilambayeque.gob.pe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');
-- Contraseña por defecto: "admin123" (cambiar después del primer login)

-- Insertar configuraciones iniciales
INSERT INTO configuracion_sitio (clave, valor, descripcion) VALUES
('sitio_nombre', 'Municipalidad Provincial de Lambayeque', 'Nombre del sitio web'),
('sitio_email', '1506655@senati.pe', 'Email principal del sitio'),
('sitio_telefono', '+51 912 558 038', 'Teléfono principal'),
('sitio_direccion', 'Plaza de Armas, Lambayeque, Perú', 'Dirección física'),
('mantenimiento', 'false', 'Modo mantenimiento del sitio');

-- Insertar datos de ejemplo para trámites
INSERT INTO tramites_mesa_partes (numero_expediente, tipo_documento, asunto, remitente, email_remitente, descripcion, estado) VALUES
('EXP-2025-001', 'Carta', 'Solicitud de Licencia de Funcionamiento', 'Juan Pérez García', 'juan.perez@email.com', 'Solicitud para licencia de funcionamiento de restaurante', 'Pendiente'),
('EXP-2025-002', 'Oficio', 'Reclamo por Servicio de Limpieza', 'María López Ruiz', 'maria.lopez@email.com', 'Reclamo por deficiente servicio de recojo de basura', 'En Proceso'),
('EXP-2025-003', 'Memorándum', 'Consulta sobre Impuesto Predial', 'Carlos Mendoza Silva', 'carlos.mendoza@email.com', 'Consulta sobre cálculo de impuesto predial 2025', 'Resuelto');

-- Insertar noticias de ejemplo
INSERT INTO noticias (titulo, contenido, imagen, enlace_externo, admin_autor) VALUES
('Nueva Plataforma Digital', 'Hemos lanzado una nueva plataforma para agilizar todos los procesos municipales y brindar mejor atención a los ciudadanos.', 'IMG/noticia 1.png', 'https://rpp.pe/politica/congreso/victor-andres-garcia-belaunde-cuestiona-eleccion-de-elvis-vergara-como-presidente-de-la-comision-de-etica-noticia-1651173', 1),
('Justicia y Seguridad', 'Chiclayo: familia pide justicia para joven de 24 años que falleció tras ser atropellado en accidente de tránsito.', 'IMG/noticia2.png', 'https://rotafono.pe/municipal-y-regional/chiclayo-lambayeque-familia-piden-justicia-para-joven-de-24-anos-que-fallecio-tras-ser-atropellado-en-cayalti-1651148', 1),
('Educación y Seguridad', 'Lambayeque: Intervienen a docente por presunto acoso contra tres escolares en institución educativa local.', 'IMG/noticia3.png', 'https://rpp.pe/peru/lambayeque/lambayeque-intervienen-a-docente-por-presunto-acoso-contra-tres-escolares-noticia-1650985', 1);
