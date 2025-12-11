<?php
require_once '../config/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarea - Gestión de Proyectos y Tareas</title>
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
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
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
            <h1><i class="fas fa-edit"></i> Editar Tarea</h1>
        </div>

        <?php
        if (!isset($_GET['id'])) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Tarea no especificada</div>';
            exit;
        }

        $tarea_id = (int)$_GET['id'];
        $error = $_GET['error'] ?? '';

        if ($error) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($error) . '</div>';
        }

        try {
            $sql = "SELECT * FROM tareas WHERE tarea_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$tarea_id]);
            $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$tarea) {
                echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Tarea no encontrada</div>';
                exit;
            }
        } catch (PDOException $e) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            exit;
        }
        ?>

        <form action="update.php" method="POST">
            <input type="hidden" name="tarea_id" value="<?php echo htmlspecialchars($tarea['tarea_id']); ?>">

            <div class="form-group">
                <label for="codigo">Código <span class="required">*</span></label>
                <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($tarea['codigo']); ?>" required disabled>
                <div class="help-text">El código no puede ser modificado</div>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción <span class="required">*</span></label>
                <textarea id="descripcion" name="descripcion" required><?php echo htmlspecialchars($tarea['descripcion']); ?></textarea>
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
                            $selected = ($row['proyecto_id'] == $tarea['proyecto_id']) ? 'selected' : '';
                            echo '<option value="' . $row['proyecto_id'] . '" ' . $selected . '>[' . htmlspecialchars($row['codigo']) . '] ' . htmlspecialchars($row['nombre']) . '</option>';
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
                    <option value="Baja" <?php echo ($tarea['prioridad'] == 'Baja') ? 'selected' : ''; ?>>Baja</option>
                    <option value="Media" <?php echo ($tarea['prioridad'] == 'Media') ? 'selected' : ''; ?>>Media</option>
                    <option value="Alta" <?php echo ($tarea['prioridad'] == 'Alta') ? 'selected' : ''; ?>>Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label for="estado">Estado <span class="required">*</span></label>
                <select id="estado" name="estado" required>
                    <option value="Pendiente" <?php echo ($tarea['estado'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="En Progreso" <?php echo ($tarea['estado'] == 'En Progreso') ? 'selected' : ''; ?>>En Progreso</option>
                    <option value="Completada" <?php echo ($tarea['estado'] == 'Completada') ? 'selected' : ''; ?>>Completada</option>
                </select>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="se_repite" name="se_repite" value="1" <?php echo ($tarea['se_repite'] == 1) ? 'checked' : ''; ?>>
                <label for="se_repite" style="margin-bottom: 0; margin-left: 8px;">¿La tarea se repite semanalmente?</label>
            </div>

            <div id="recurrencia-fields">
                <div class="form-group conditional-field" id="field-dia-semana" <?php echo ($tarea['se_repite'] == 1) ? 'class="form-group conditional-field show"' : ''; ?>>
                    <label for="dia_semana_repeticion">Día de la Semana (cuando se repite)</label>
                    <select id="dia_semana_repeticion" name="dia_semana_repeticion">
                        <option value="">-- Seleccionar día --</option>
                        <option value="0" <?php echo ($tarea['dia_semana_repeticion'] == 0) ? 'selected' : ''; ?>>Domingo</option>
                        <option value="1" <?php echo ($tarea['dia_semana_repeticion'] == 1) ? 'selected' : ''; ?>>Lunes</option>
                        <option value="2" <?php echo ($tarea['dia_semana_repeticion'] == 2) ? 'selected' : ''; ?>>Martes</option>
                        <option value="3" <?php echo ($tarea['dia_semana_repeticion'] == 3) ? 'selected' : ''; ?>>Miércoles</option>
                        <option value="4" <?php echo ($tarea['dia_semana_repeticion'] == 4) ? 'selected' : ''; ?>>Jueves</option>
                        <option value="5" <?php echo ($tarea['dia_semana_repeticion'] == 5) ? 'selected' : ''; ?>>Viernes</option>
                        <option value="6" <?php echo ($tarea['dia_semana_repeticion'] == 6) ? 'selected' : ''; ?>>Sábado</option>
                    </select>
                </div>

                <div class="form-group conditional-field" id="field-fecha-limite" <?php echo ($tarea['se_repite'] == 0) ? 'class="form-group conditional-field show"' : ''; ?>>
                    <label for="fecha_limite">Fecha Límite (cuando NO se repite)</label>
                    <input type="date" id="fecha_limite" name="fecha_limite" value="<?php echo htmlspecialchars($tarea['fecha_limite'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar Cambios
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

        function toggleFields() {
            if (seRepiteCheckbox.checked) {
                diaField.classList.add('show');
                fechaField.classList.remove('show');
            } else {
                diaField.classList.remove('show');
                fechaField.classList.add('show');
            }
        }

        seRepiteCheckbox.addEventListener('change', toggleFields);
    </script>
</body>
</html>
