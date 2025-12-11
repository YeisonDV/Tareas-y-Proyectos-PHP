# 🔗 Modelo Relacional

## **Notación Relacional**

```
PERSONAS (persona_id, nombre, email, telefono, departamento, rol, activo, creado_en)
    PK: persona_id
    AK: email

PROYECTOS (proyecto_id, codigo, nombre, descripcion, fecha_inicio, fecha_fin_estimada, 
           fecha_fin_real, estado, responsable_id, proyecto_padre_id, creado_en, actualizado_en)
    PK: proyecto_id
    AK: codigo
    FK: responsable_id → PERSONAS(persona_id)
    FK: proyecto_padre_id → PROYECTOS(proyecto_id) [NULL]

TAREAS (tarea_id, codigo, nombre, descripcion, proyecto_id, fecha_limite, se_repite, 
        dia_semana_repeticion, estado, prioridad, creado_en, actualizado_en)
    PK: tarea_id
    AK: codigo
    FK: proyecto_id → PROYECTOS(proyecto_id) NOT NULL

ASIGNACIONES (asignacion_id, tarea_id, persona_id, fecha_asignacion, 
              porcentaje_dedicacion, estado_asignacion, creado_en)
    PK: asignacion_id
    FK: tarea_id → TAREAS(tarea_id)
    FK: persona_id → PERSONAS(persona_id)
    AK: (tarea_id, persona_id)
```

---

## **Desglose de Atributos**

### PERSONAS
| Atributo | Tipo | Restricción | Descripción |
|----------|------|-------------|-------------|
| persona_id | INT | PK, AUTO_INCREMENT | Identificador único |
| nombre | VARCHAR(150) | NOT NULL | Nombre completo |
| email | VARCHAR(150) | UNIQUE, NOT NULL | Email corporativo |
| telefono | VARCHAR(20) | NULL | Teléfono opcional |
| departamento | VARCHAR(100) | NULL | Ej: "Desarrollo", "Marketing" |
| rol | VARCHAR(100) | NULL | Ej: "Desarrollador", "Manager" |
| activo | BOOLEAN | DEFAULT TRUE | Si está activo en el sistema |
| creado_en | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Fecha de registro |

### PROYECTOS
| Atributo | Tipo | Restricción | Descripción |
|----------|------|-------------|-------------|
| proyecto_id | INT | PK, AUTO_INCREMENT | Identificador único |
| codigo | VARCHAR(20) | UNIQUE, NOT NULL | Ej: "PROY-001" |
| nombre | VARCHAR(150) | NOT NULL | Nombre del proyecto |
| descripcion | TEXT | NULL | Descripción detallada |
| fecha_inicio | DATE | NULL | Cuándo comienza |
| fecha_fin_estimada | DATE | NULL | Fecha planeada |
| fecha_fin_real | DATE | NULL | Fecha real de finalización |
| estado | ENUM | DEFAULT 'Activo' | 'Activo', 'Pausa', 'Finalizado' |
| responsable_id | INT | FK, NOT NULL | Quién lo dirige |
| proyecto_padre_id | INT | FK, NULL | Del cual depende |
| creado_en | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Cuándo se creó |
| actualizado_en | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Último cambio |

### TAREAS
| Atributo | Tipo | Restricción | Descripción |
|----------|------|-------------|-------------|
| tarea_id | INT | PK, AUTO_INCREMENT | Identificador único |
| codigo | VARCHAR(20) | UNIQUE, NOT NULL | Ej: "TAREA-001" |
| nombre | VARCHAR(150) | NOT NULL | Nombre de la tarea |
| descripcion | TEXT | NULL | Descripción detallada |
| proyecto_id | INT | FK, NOT NULL | A cuál proyecto pertenece |
| fecha_limite | DATE | NULL | Cuándo debe terminar |
| se_repite | BOOLEAN | DEFAULT FALSE | ¿Es recurrente? |
| dia_semana_repeticion | INT | NULL | 0-6 (Dom-Sab) si se repite |
| estado | ENUM | DEFAULT 'Pendiente' | 'Pendiente', 'En Proceso', 'Completada' |
| prioridad | ENUM | DEFAULT 'Media' | 'Baja', 'Media', 'Alta' |
| creado_en | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Cuándo se creó |
| actualizado_en | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP ON UPDATE | Último cambio |

### ASIGNACIONES
| Atributo | Tipo | Restricción | Descripción |
|----------|------|-------------|-------------|
| asignacion_id | INT | PK, AUTO_INCREMENT | Identificador único |
| tarea_id | INT | FK, NOT NULL | Cuál tarea |
| persona_id | INT | FK, NOT NULL | A quién |
| fecha_asignacion | DATE | NULL | Cuándo se asignó |
| porcentaje_dedicacion | INT | 0-100, DEFAULT 100 | % del tiempo dedicado |
| estado_asignacion | ENUM | DEFAULT 'Asignada' | 'Asignada', 'En Progreso', 'Completada' |
| creado_en | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Cuándo se asignó |

---

## **Restricciones de Integridad**

### Claves Primarias (PK)
- PERSONAS.persona_id
- PROYECTOS.proyecto_id
- TAREAS.tarea_id
- ASIGNACIONES.asignacion_id

### Claves Alternativas (AK)
- PERSONAS.email
- PROYECTOS.codigo
- TAREAS.codigo

### Claves Foráneas (FK)
- PROYECTOS.responsable_id → PERSONAS.persona_id (ON DELETE RESTRICT)
- PROYECTOS.proyecto_padre_id → PROYECTOS.proyecto_id (ON DELETE SET NULL)
- TAREAS.proyecto_id → PROYECTOS.proyecto_id (ON DELETE CASCADE)
- ASIGNACIONES.tarea_id → TAREAS.tarea_id (ON DELETE CASCADE)
- ASIGNACIONES.persona_id → PERSONAS.persona_id (ON DELETE CASCADE)

### Restricciones Únicas (UNIQUE)
- ASIGNACIONES: (tarea_id, persona_id) - No puede haber duplicados

### Reglas de Negocio
1. `fecha_fin_estimada >= fecha_inicio`
2. Si `se_repite = TRUE`, entonces `dia_semana_repeticion NOT NULL`
3. Si `se_repite = FALSE`, entonces `fecha_limite NOT NULL`
4. `porcentaje_dedicacion` entre 0 y 100
5. No puede haber dos asignaciones iguales
6. Un proyecto no puede ser padre de sí mismo

---

## **Conexiones y Cascadas**

### Cascadas de Eliminación
- **Eliminar PERSONAS**: 
  - Los PROYECTOS donde es responsable: RESTRICT (no se puede eliminar)
  - Las ASIGNACIONES: CASCADE (se eliminan)

- **Eliminar PROYECTOS**:
  - Las TAREAS: CASCADE (se eliminan con el proyecto)
  - Las ASIGNACIONES (indirectamente): CASCADE

- **Eliminar TAREAS**:
  - Las ASIGNACIONES: CASCADE (se eliminan)

---

## **Ejemplo de Instancias**

### PERSONAS
```
persona_id | nombre    | email           | departamento | rol
-----------|-----------|-----------------|--------------|-------------
1          | Juan P.   | juan@example.es | Desarrollo   | Developer
2          | María G.  | maria@example.es| Desarrollo   | Tech Lead
3          | Ana L.    | ana@example.es  | Marketing    | Marketing Mgr
```

### PROYECTOS
```
proyecto_id | codigo    | nombre        | estado   | responsable_id | proyecto_padre_id
------------|-----------|---------------|----------|----------------|------------------
1           | PROY-001  | App Móvil     | Activo   | 2              | NULL
2           | PROY-002  | Backend API   | Activo   | 2              | 1
3           | PROY-003  | Testing       | Pausa    | 2              | 2
```

### TAREAS
```
tarea_id | codigo      | nombre          | proyecto_id | fecha_limite | se_repite
---------|-------------|-----------------|-------------|--------------|----------
1        | TAREA-001   | Diseño UI       | 1           | 2025-01-15   | FALSE
2        | TAREA-002   | Backend API     | 2           | 2025-01-22   | FALSE
3        | TAREA-003   | Publicar RRSS   | 1           | NULL         | TRUE (Lunes)
```

### ASIGNACIONES
```
asignacion_id | tarea_id | persona_id | fecha_asignacion | porcentaje_dedicacion
--------------|----------|------------|------------------|---------------------
1             | 1        | 1          | 2024-12-10       | 100
2             | 2        | 1          | 2024-12-10       | 80
2             | 2        | 2          | 2024-12-10       | 20
3             | 3        | 3          | 2024-12-10       | 100
```
