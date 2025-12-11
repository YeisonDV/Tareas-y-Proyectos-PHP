-- ========================================
-- SCRIPT SQL: GESTIÓN DE PROYECTOS Y TAREAS
-- ========================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS gestion_proyectos;
USE gestion_proyectos;

-- ========================================
-- TABLA: PERSONAS
-- ========================================
CREATE TABLE IF NOT EXISTS personas (
    persona_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20),
    departamento VARCHAR(100),
    rol VARCHAR(100),
    activo BOOLEAN DEFAULT TRUE,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_activo (activo)
);

-- ========================================
-- TABLA: PROYECTOS
-- ========================================
CREATE TABLE IF NOT EXISTS proyectos (
    proyecto_id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin_estimada DATE,
    fecha_fin_real DATE,
    estado ENUM('Activo', 'Pausa', 'Finalizado') DEFAULT 'Activo',
    responsable_id INT NOT NULL,
    proyecto_padre_id INT,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (responsable_id) REFERENCES personas(persona_id) ON DELETE RESTRICT,
    FOREIGN KEY (proyecto_padre_id) REFERENCES proyectos(proyecto_id) ON DELETE SET NULL,
    
    INDEX idx_codigo (codigo),
    INDEX idx_estado (estado),
    INDEX idx_responsable (responsable_id),
    INDEX idx_padre (proyecto_padre_id)
);

-- ========================================
-- TABLA: TAREAS
-- ========================================
CREATE TABLE IF NOT EXISTS tareas (
    tarea_id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    proyecto_id INT NOT NULL,
    fecha_limite DATE,
    se_repite BOOLEAN DEFAULT FALSE,
    dia_semana_repeticion INT,
    -- 0=Domingo, 1=Lunes, 2=Martes, 3=Miércoles, 4=Jueves, 5=Viernes, 6=Sábado
    estado ENUM('Pendiente', 'En Proceso', 'Completada') DEFAULT 'Pendiente',
    prioridad ENUM('Baja', 'Media', 'Alta') DEFAULT 'Media',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (proyecto_id) REFERENCES proyectos(proyecto_id) ON DELETE CASCADE,
    
    INDEX idx_codigo (codigo),
    INDEX idx_proyecto (proyecto_id),
    INDEX idx_estado (estado),
    INDEX idx_prioridad (prioridad),
    INDEX idx_fecha_limite (fecha_limite)
);

-- ========================================
-- TABLA: ASIGNACIONES
-- ========================================
CREATE TABLE IF NOT EXISTS asignaciones (
    asignacion_id INT AUTO_INCREMENT PRIMARY KEY,
    tarea_id INT NOT NULL,
    persona_id INT NOT NULL,
    fecha_asignacion DATE,
    porcentaje_dedicacion INT DEFAULT 100 CHECK (porcentaje_dedicacion >= 0 AND porcentaje_dedicacion <= 100),
    estado_asignacion ENUM('Asignada', 'En Progreso', 'Completada') DEFAULT 'Asignada',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tarea_id) REFERENCES tareas(tarea_id) ON DELETE CASCADE,
    FOREIGN KEY (persona_id) REFERENCES personas(persona_id) ON DELETE CASCADE,
    UNIQUE KEY uq_tarea_persona (tarea_id, persona_id),
    
    INDEX idx_tarea (tarea_id),
    INDEX idx_persona (persona_id),
    INDEX idx_estado (estado_asignacion)
);

-- ========================================
-- DATOS DE EJEMPLO
-- ========================================

-- Insertar personas
INSERT INTO personas (nombre, email, departamento, rol) VALUES
('Juan Pérez García', 'juan.perez@example.es', 'Desarrollo', 'Desarrollador Senior'),
('María García López', 'maria.garcia@example.es', 'Desarrollo', 'Tech Lead'),
('Ana López Martínez', 'ana.lopez@example.es', 'Marketing', 'Community Manager'),
('Carlos Rodríguez', 'carlos.rodriguez@example.es', 'Desarrollo', 'Desarrollador Junior'),
('Sofia Martínez', 'sofia.martinez@example.es', 'Diseño', 'Diseñador UI/UX');

-- Insertar proyectos
INSERT INTO proyectos (codigo, nombre, descripcion, fecha_inicio, fecha_fin_estimada, responsable_id, proyecto_padre_id, estado) VALUES
('PROY-2025-001', 'Aplicación Móvil', 'Desarrollo de app iOS/Android', '2025-01-01', '2025-06-30', 2, NULL, 'Activo'),
('PROY-2025-002', 'Backend API REST', 'API para la app móvil', '2025-01-15', '2025-04-30', 2, 1, 'Activo'),
('PROY-2025-003', 'Testing QA', 'Pruebas de calidad', '2025-04-01', '2025-05-30', 2, 2, 'Pausa'),
('PROY-2025-004', 'Campaña Marketing', 'Campaña de lanzamiento', '2025-02-01', '2025-03-31', 3, NULL, 'Activo'),
('PROY-2025-005', 'Diseño UI/UX', 'Diseño de interfaz', '2025-01-01', '2025-02-28', 5, 1, 'Activo');

-- Insertar tareas
INSERT INTO tareas (codigo, nombre, descripcion, proyecto_id, fecha_limite, se_repite, dia_semana_repeticion, estado, prioridad) VALUES
-- Proyecto PROY-2025-001 (App Móvil)
('TAREA-001', 'Definir requisitos', 'Reunión con stakeholders', 1, '2025-01-10', FALSE, NULL, 'En Proceso', 'Alta'),
('TAREA-002', 'Mockups iniciales', 'Crear mockups en Figma', 1, '2025-01-20', FALSE, NULL, 'Pendiente', 'Media'),

-- Proyecto PROY-2025-002 (Backend API)
('TAREA-003', 'Diseñar BD', 'Diseñar esquema de BD', 2, '2025-02-01', FALSE, NULL, 'Pendiente', 'Alta'),
('TAREA-004', 'Implementar autenticación', 'JWT y OAuth2', 2, '2025-02-15', FALSE, NULL, 'Pendiente', 'Alta'),
('TAREA-005', 'Testing unitario', 'Escribir unit tests', 2, '2025-03-15', FALSE, NULL, 'Pendiente', 'Media'),

-- Proyecto PROY-2025-003 (Testing)
('TAREA-006', 'Plan de pruebas', 'Crear plan QA', 3, '2025-04-10', FALSE, NULL, 'Pendiente', 'Alta'),
('TAREA-007', 'Pruebas funcionales', 'Testing funcional completo', 3, '2025-05-01', FALSE, NULL, 'Pendiente', 'Alta'),

-- Proyecto PROY-2025-004 (Marketing)
('TAREA-008', 'Publicar en RRSS', 'Publicar contenido semanal', 4, NULL, TRUE, 1, 'En Proceso', 'Media'),
('TAREA-009', 'Newsletter semanal', 'Enviar newsletter', 4, NULL, TRUE, 4, 'Pendiente', 'Media'),
('TAREA-010', 'Crear contenido blog', 'Escribir artículos', 4, '2025-03-31', FALSE, NULL, 'Pendiente', 'Baja'),

-- Proyecto PROY-2025-005 (Diseño UI/UX)
('TAREA-011', 'Wireframes app', 'Crear wireframes', 5, '2025-01-30', FALSE, NULL, 'En Proceso', 'Alta'),
('TAREA-012', 'Design System', 'Crear design system', 5, '2025-02-28', FALSE, NULL, 'Pendiente', 'Media');

-- Insertar asignaciones
INSERT INTO asignaciones (tarea_id, persona_id, fecha_asignacion, porcentaje_dedicacion, estado_asignacion) VALUES
-- TAREA-001: Definir requisitos
(1, 2, '2024-12-20', 100, 'En Progreso'),

-- TAREA-002: Mockups iniciales
(2, 5, '2024-12-21', 100, 'Asignada'),

-- TAREA-003: Diseñar BD
(3, 1, '2024-12-22', 100, 'Asignada'),

-- TAREA-004: Implementar autenticación
(4, 1, '2024-12-22', 80, 'Asignada'),
(4, 4, '2024-12-22', 20, 'Asignada'),

-- TAREA-005: Testing unitario
(5, 4, '2024-12-22', 100, 'Asignada'),

-- TAREA-006: Plan de pruebas
(6, 2, '2024-12-22', 100, 'Asignada'),

-- TAREA-007: Pruebas funcionales
(7, 2, '2024-12-22', 50, 'Asignada'),
(7, 4, '2024-12-22', 50, 'Asignada'),

-- TAREA-008: Publicar en RRSS
(8, 3, '2024-12-20', 100, 'En Progreso'),

-- TAREA-009: Newsletter semanal
(9, 3, '2024-12-21', 100, 'Asignada'),

-- TAREA-010: Crear contenido blog
(10, 3, '2024-12-22', 75, 'Asignada'),

-- TAREA-011: Wireframes app
(11, 5, '2024-12-20', 100, 'En Progreso'),

-- TAREA-012: Design System
(12, 5, '2024-12-22', 100, 'Asignada');

-- ========================================
-- VISTAS ÚTILES (OPCIONAL)
-- ========================================

-- Vista: Tareas pendientes con responsable
CREATE VIEW IF NOT EXISTS v_tareas_pendientes AS
SELECT 
    t.tarea_id,
    t.codigo,
    t.nombre,
    p.nombre AS proyecto,
    pr.nombre AS responsable_tarea,
    t.fecha_limite,
    t.prioridad
FROM tareas t
JOIN proyectos p ON t.proyecto_id = p.proyecto_id
JOIN asignaciones a ON t.tarea_id = a.tarea_id
JOIN personas pr ON a.persona_id = pr.persona_id
WHERE t.estado = 'Pendiente'
ORDER BY t.prioridad DESC, t.fecha_limite ASC;

-- Vista: Carga de trabajo por persona
CREATE VIEW IF NOT EXISTS v_carga_trabajo AS
SELECT 
    p.nombre,
    COUNT(DISTINCT a.tarea_id) AS total_tareas,
    SUM(a.porcentaje_dedicacion) / COUNT(DISTINCT a.tarea_id) AS dedicacion_promedio
FROM personas p
LEFT JOIN asignaciones a ON p.persona_id = a.persona_id
LEFT JOIN tareas t ON a.tarea_id = t.tarea_id AND t.estado != 'Completada'
GROUP BY p.persona_id, p.nombre;

-- Vista: Proyectos y sus dependencias
CREATE VIEW IF NOT EXISTS v_dependencias_proyectos AS
SELECT 
    p1.codigo AS proyecto,
    p1.nombre AS nombre_proyecto,
    p2.codigo AS proyecto_padre,
    p2.nombre AS nombre_padre,
    p1.estado
FROM proyectos p1
LEFT JOIN proyectos p2 ON p1.proyecto_padre_id = p2.proyecto_id
ORDER BY p2.codigo, p1.codigo;
