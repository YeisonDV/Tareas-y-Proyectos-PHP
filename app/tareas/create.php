<?php
require_once '../config/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Tarea - Gestión de Proyectos y Tareas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0d1b2a 0%, #1a3a52 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 30px;
        }
        .header {
            margin-bottom: 30px;
            border-bottom: 2px solid #004c97;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #333;
            font-size: 24px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0066cc;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        input[type="text"],
        input[type="date"],
        input[type="number"],
        input[type="checkbox"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #0066cc;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .required {
            color: #dc3545;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0066cc 0%, #004a99 100%);
            color: white;
            flex: 1;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-secondary {
            background: #f5f5f5;
            color: #333;
            flex: 1;
            border: 1px solid #ddd;
        }
        .btn-secondary:hover {
            background: #e9e9e9;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
        }
        .help-text {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        .conditional-field {
            display: none;
        }
        .conditional-field.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="list.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver a Tareas
        </a>

        <div class="header">
            <h1><i class="fas fa-plus-circle"></i> Crear Nueva Tarea</h1>
        </div>

        <form action="store.php" method="POST">
            <div class="form-group">
                <label for="codigo">Código <span class="required">*</span></label>
                <input type="text" id="codigo" name="codigo" placeholder="Ej: TAREA-001" required>
                <div class="help-text">Identificador único para la tarea</div>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción <span class="required">*</span></label>
                <textarea id="descripcion" name="descripcion" placeholder="Describe la tarea..." required></textarea>
            </div>

            <div class="form-group">
                <label for="proyecto_id">Proyecto <span class="required">*</span></label>
                <select id="proyecto_id" name="proyecto_id" required>
                    <option value="">-- Seleccionar proyecto --</option>
                    <?php
                    try {
                        $sql = "SELECT proyecto_id, codigo, nombre FROM proyectos ORDER BY codigo";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<option value="' . $row['proyecto_id'] . '">[' . htmlspecialchars($row['codigo']) . '] ' . htmlspecialchars($row['nombre']) . '</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option value="">Error al cargar proyectos</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="prioridad">Prioridad <span class="required">*</span></label>
                <select id="prioridad" name="prioridad" required>
                    <option value="">-- Seleccionar prioridad --</option>
                    <option value="Baja">Baja</option>
                    <option value="Media">Media</option>
                    <option value="Alta">Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label for="estado">Estado <span class="required">*</span></label>
                <select id="estado" name="estado" required>
                    <option value="">-- Seleccionar estado --</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="En Progreso">En Progreso</option>
                    <option value="Completada">Completada</option>
                </select>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="se_repite" name="se_repite" value="1">
                <label for="se_repite" style="margin-bottom: 0; margin-left: 8px;">¿La tarea se repite semanalmente?</label>
            </div>

            <div id="recurrencia-fields">
                <div class="form-group conditional-field" id="field-dia-semana">
                    <label for="dia_semana_repeticion">Día de la Semana (cuando se repite) <span class="required">*</span></label>
                    <select id="dia_semana_repeticion" name="dia_semana_repeticion">
                        <option value="">-- Seleccionar día --</option>
                        <option value="0">Domingo</option>
                        <option value="1">Lunes</option>
                        <option value="2">Martes</option>
                        <option value="3">Miércoles</option>
                        <option value="4">Jueves</option>
                        <option value="5">Viernes</option>
                        <option value="6">Sábado</option>
                    </select>
                </div>

                <div class="form-group conditional-field" id="field-fecha-limite">
                    <label for="fecha_limite">Fecha Límite (cuando NO se repite) <span class="required">*</span></label>
                    <input type="date" id="fecha_limite" name="fecha_limite">
                    <div class="help-text">Requerida si la tarea no se repite</div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Tarea
                </button>
                <a href="list.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>

    <script>
        const seRepiteCheckbox = document.getElementById('se_repite');
        const diaField = document.getElementById('field-dia-semana');
        const fechaField = document.getElementById('field-fecha-limite');
        const diaInput = document.getElementById('dia_semana_repeticion');
        const fechaInput = document.getElementById('fecha_limite');

        function toggleFields() {
            if (seRepiteCheckbox.checked) {
                diaField.classList.add('show');
                fechaField.classList.remove('show');
                diaInput.required = true;
                fechaInput.required = false;
            } else {
                diaField.classList.remove('show');
                fechaField.classList.add('show');
                diaInput.required = false;
                fechaInput.required = true;
            }
        }

        seRepiteCheckbox.addEventListener('change', toggleFields);
        
        // Inicializar
        fechaField.classList.add('show');
    </script>
</body>
</html>
