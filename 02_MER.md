#  MER - Modelo Entidad Relación

## **Diagrama ER (Mermaid)**

```mermaid
erDiagram
    PERSONAS ||--o{ PROYECTOS : responsable
    PERSONAS ||--o{ ASIGNACIONES : asigna
    PROYECTOS ||--o{ TAREAS : contiene
    PROYECTOS ||--o{ PROYECTOS : depende
    TAREAS ||--o{ ASIGNACIONES : tiene

    PERSONAS {
        int persona_id PK
        string nombre
        string email
        string telefono
        string departamento
        string rol
        boolean activo
        timestamp creado_en
    }

    PROYECTOS {
        int proyecto_id PK
        string codigo UK
        string nombre
        text descripcion
        date fecha_inicio
        date fecha_fin_estimada
        date fecha_fin_real "nullable"
        string estado
        int responsable_id FK
        int proyecto_padre_id FK "nullable"
        timestamp creado_en
        timestamp actualizado_en
    }

    TAREAS {
        int tarea_id PK
        string codigo UK
        string nombre
        text descripcion
        date fecha_limite "nullable"
        boolean se_repite
        int dia_semana_rep "nullable"
        string estado
        string prioridad
        int proyecto_id FK
        timestamp creado_en
        timestamp actualizado_en
    }

    ASIGNACIONES {
        int asignacion_id PK
        int tarea_id FK
        int persona_id FK
        date fecha_asignacion
        int porcentaje_dedicacion
        string estado_asignacion
        timestamp creado_en
    }
```

---

## **Resumen de Relaciones**

| De | A | Tipo | Descripción |
|---|---|------|-------------|
| PERSONAS | PROYECTOS | 1:N | Una persona es responsable de muchos proyectos |
| PROYECTOS | TAREAS | 1:N | Un proyecto contiene muchas tareas |
| PROYECTOS | PROYECTOS | N:1 (Reflexiva) | Un proyecto puede depender de otro |
| TAREAS | ASIGNACIONES | 1:N | Una tarea puede tener muchas asignaciones |
| PERSONAS | ASIGNACIONES | 1:N | Una persona puede tener muchas asignaciones |

---

## **Cardinalidad**

- **PERSONAS (1) → (N) PROYECTOS**: Un responsable puede dirigir varios proyectos
- **PROYECTOS (1) → (N) TAREAS**: Un proyecto tiene varias tareas
- **PROYECTOS (N) → (1) PROYECTOS**: Relación reflexiva de dependencia
- **TAREAS (N) ← (N) PERSONAS**: Muchas relaciones de asignación
  - A través de tabla intermedia ASIGNACIONES

---

## **Atributos Clave por Entidad**

### PERSONAS
- Identificador único: `persona_id`
- Clave alternativa: `email`

### PROYECTOS
- Identificador único: `proyecto_id`
- Clave alternativa: `codigo`
- Puede ser padre o hijo (reflexiva)

### TAREAS
- Identificador único: `tarea_id`
- Clave alternativa: `codigo`
- Pertenece siempre a un proyecto

### ASIGNACIONES
- Identificador único: `asignacion_id`
- Claves foráneas: `tarea_id`, `persona_id`
- Restricción: No puede haber dos asignaciones iguales (UNIQUE)
