# 📊 Proyecto: Gestión de Proyectos y Tareas
## Análisis de Requisitos

---

## 🎯 **REQUISITOS DEL SISTEMA**

### Entidades Principales:

1. **PROYECTOS**
   - Código único
   - Nombre
   - Descripción
   - Fecha de inicio
   - Fecha de fin (estimada)
   - Estado (Activo, En Pausa, Finalizado)
   - Puede depender de otro proyecto
   - Responsable (persona)

2. **TAREAS**
   - Código único
   - Nombre
   - Descripción
   - Pertenece a un PROYECTO
   - Fecha límite (OPCIONAL - puede no tener)
   - Se repite semanalmente (SÍ/NO)
   - Si se repite: día de la semana
   - Estado (Pendiente, En Proceso, Completada)
   - Prioridad (Baja, Media, Alta)

3. **PERSONAS** (Recursos)
   - Nombre
   - Email
   - Teléfono
   - Departamento/Rol

4. **ASIGNACIONES** (Relación muchos a muchos entre TAREAS y PERSONAS)
   - Una tarea puede asignarse a varios recursos
   - Una persona puede tener varias tareas
   - Fecha de asignación
   - Porcentaje de dedicación (0-100%)

5. **DEPENDENCIAS DE PROYECTOS**
   - Un proyecto puede depender de otro
   - Tabla de relación: proyecto_id → proyecto_dependencia_id

---

## 📋 **ATRIBUTOS DETALLADOS**

### PROYECTOS
```
- proyecto_id (INT, PK, AUTO_INCREMENT)
- codigo (VARCHAR 20, UNIQUE)
- nombre (VARCHAR 150, NOT NULL)
- descripcion (TEXT)
- fecha_inicio (DATE)
- fecha_fin_estimada (DATE)
- fecha_fin_real (DATE, NULL)
- estado (ENUM: 'Activo', 'Pausa', 'Finalizado')
- responsable_id (INT, FK → personas)
- proyecto_padre_id (INT, FK → proyectos, NULL)
- creado_en (TIMESTAMP)
- actualizado_en (TIMESTAMP)
```

### TAREAS
```
- tarea_id (INT, PK, AUTO_INCREMENT)
- codigo (VARCHAR 20, UNIQUE)
- nombre (VARCHAR 150, NOT NULL)
- descripcion (TEXT)
- proyecto_id (INT, FK → proyectos, NOT NULL)
- fecha_limite (DATE, NULL)
- se_repite (BOOLEAN, DEFAULT FALSE)
- dia_semana_repeticion (INT, NULL) - 0=Domingo, 1=Lunes... 6=Sábado
- estado (ENUM: 'Pendiente', 'En Proceso', 'Completada')
- prioridad (ENUM: 'Baja', 'Media', 'Alta')
- creado_en (TIMESTAMP)
- actualizado_en (TIMESTAMP)
```

### PERSONAS
```
- persona_id (INT, PK, AUTO_INCREMENT)
- nombre (VARCHAR 150, NOT NULL)
- email (VARCHAR 150, UNIQUE, NOT NULL)
- telefono (VARCHAR 20)
- departamento (VARCHAR 100)
- rol (VARCHAR 100)
- activo (BOOLEAN, DEFAULT TRUE)
- creado_en (TIMESTAMP)
```

### ASIGNACIONES
```
- asignacion_id (INT, PK, AUTO_INCREMENT)
- tarea_id (INT, FK → tareas, NOT NULL)
- persona_id (INT, FK → personas, NOT NULL)
- fecha_asignacion (DATE)
- porcentaje_dedicacion (INT, 0-100, DEFAULT 100)
- estado_asignacion (ENUM: 'Asignada', 'En Progreso', 'Completada')
- creado_en (TIMESTAMP)
- UNIQUE(tarea_id, persona_id)
```

---

## 🔗 **RELACIONES**

```
PROYECTOS (1) ────< TAREAS (N)
   │
   └─ (1) puede depender de otro (1) PROYECTO

PROYECTOS (1) ────< PERSONAS (N) [1 responsable]

TAREAS (N) ────< ASIGNACIONES (1)
PERSONAS (N) ────< ASIGNACIONES (1)
```

---

## 📊 **CASOS DE USO**

### Caso 1: Proyecto con tareas simples
```
Proyecto: "App Móvil"
├─ Tarea 1: "Diseño UI" (Sin repetición, fecha límite: 15/12)
├─ Tarea 2: "Backend API" (Sin repetición, fecha límite: 22/12)
└─ Asignación:
   - Tarea 1 → Juan (100%)
   - Tarea 2 → María (80%), Carlos (20%)
```

### Caso 2: Tarea que se repite semanalmente
```
Proyecto: "Marketing"
└─ Tarea: "Publicar en redes sociales" (Se repite cada LUNES)
   - No tiene fecha límite
   - Asignado a: Ana (100%)
```

### Caso 3: Proyectos dependientes
```
Proyecto A: "Planificación" (Padre)
   ↓ (depende de)
Proyecto B: "Desarrollo"
   ↓ (depende de)
Proyecto C: "Testing"
```

---

## ✅ **VALIDACIONES REQUERIDAS**

1. No puedes crear una tarea sin proyecto
2. No puedes asignar una tarea a una persona dos veces
3. Si la tarea se repite, debe tener un día de semana
4. Si la tarea no se repite, debe tener fecha límite
5. Un proyecto no puede depender de sí mismo
6. La fecha de fin no puede ser anterior a la fecha de inicio

---

## 🎓 **APRENDIZAJES CLAVE**

Este proyecto enseña:
- ✓ Relaciones complejas (1:N, N:N)
- ✓ Claves foráneas y cascadas
- ✓ Datos opcionales (NULL)
- ✓ Enum types
- ✓ Lógica de negocio en BD
- ✓ Integridad referencial
