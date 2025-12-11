<?php
require_once '../config/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Asignación - Gestión de Proyectos y Tareas</title>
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
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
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
        .help-text {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        .field-disabled {
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="list.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver a Asignaciones
        </a>

        <div class="header">
            <h1><i class="fas fa-edit"></i> Editar Asignación</h1>
        </div>

        <?php
        if (!isset($_GET['id'])) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Asignación no especificada</div>';
            exit;
        }

        $asignacion_id = (int)$_GET['id'];
        $error = $_GET['error'] ?? '';

        if ($error) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($error) . '</div>';
        }

        try {
            $sql = "SELECT a.*, t.codigo as tarea_codigo, t.descripcion as tarea_desc, 
                           p.nombre as persona_nombre, p.email as persona_email
                    FROM asignaciones a
                    LEFT JOIN tareas t ON a.tarea_id = t.tarea_id
                    LEFT JOIN personas p ON a.persona_id = p.persona_id
                    WHERE a.asignacion_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$asignacion_id]);
            $asignacion = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$asignacion) {
                echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Asignación no encontrada</div>';
                exit;
            }
        } catch (PDOException $e) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            exit;
        }
        ?>

        <form action="update.php" method="POST">
            <input type="hidden" name="asignacion_id" value="<?php echo htmlspecialchars($asignacion['asignacion_id']); ?>">

            <div class="form-group">
                <label for="tarea">Tarea</label>
                <input type="text" id="tarea" value="<?php echo '[' . htmlspecialchars($asignacion['tarea_codigo']) . '] ' . htmlspecialchars($asignacion['tarea_desc']); ?>" disabled class="field-disabled">
                <div class="help-text">No se puede cambiar la tarea</div>
            </div>

            <div class="form-group">
                <label for="persona">Persona</label>
                <input type="text" id="persona" value="<?php echo htmlspecialchars($asignacion['persona_nombre']) . ' (' . htmlspecialchars($asignacion['persona_email']) . ')'; ?>" disabled class="field-disabled">
                <div class="help-text">No se puede cambiar la persona</div>
            </div>

            <div class="form-group">
                <label for="porcentaje_dedicacion">% Dedicación <span class="required">*</span></label>
                <input type="number" id="porcentaje_dedicacion" name="porcentaje_dedicacion" min="0" max="100" value="<?php echo htmlspecialchars($asignacion['porcentaje_dedicacion']); ?>" required>
                <div class="help-text">Entre 0 y 100 (porcentaje de tiempo)</div>
            </div>

            <div class="form-group">
                <label for="estado_asignacion">Estado <span class="required">*</span></label>
                <select id="estado_asignacion" name="estado_asignacion" required>
                    <option value="Asignada" <?php echo ($asignacion['estado_asignacion'] == 'Asignada') ? 'selected' : ''; ?>>Asignada</option>
                    <option value="En Curso" <?php echo ($asignacion['estado_asignacion'] == 'En Curso') ? 'selected' : ''; ?>>En Curso</option>
                    <option value="Completada" <?php echo ($asignacion['estado_asignacion'] == 'Completada') ? 'selected' : ''; ?>>Completada</option>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha_asignacion">Fecha de Asignación</label>
                <input type="text" id="fecha_asignacion" value="<?php echo htmlspecialchars($asignacion['fecha_asignacion']); ?>" disabled class="field-disabled">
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
</body>
</html>
