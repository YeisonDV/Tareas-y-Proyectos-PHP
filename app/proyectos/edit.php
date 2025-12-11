<?php
require_once '../config/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Proyecto - Gestión de Proyectos y Tareas</title>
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
    </style>
</head>
<body>
    <div class="container">
        <a href="list.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver a Proyectos
        </a>

        <div class="header">
            <h1><i class="fas fa-edit"></i> Editar Proyecto</h1>
        </div>

        <?php
        if (!isset($_GET['id'])) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Proyecto no especificado</div>';
            exit;
        }

        $proyecto_id = (int)$_GET['id'];
        $error = $_GET['error'] ?? '';

        if ($error) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($error) . '</div>';
        }

        try {
            $sql = "SELECT * FROM proyectos WHERE proyecto_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$proyecto_id]);
            $proyecto = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$proyecto) {
                echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Proyecto no encontrado</div>';
                exit;
            }
        } catch (PDOException $e) {
            echo '<div class="error"><i class="fas fa-exclamation-circle"></i> Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            exit;
        }
        ?>

        <form action="update.php" method="POST">
            <input type="hidden" name="proyecto_id" value="<?php echo htmlspecialchars($proyecto['proyecto_id']); ?>">

            <div class="form-group">
                <label for="codigo">Código <span class="required">*</span></label>
                <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($proyecto['codigo']); ?>" required disabled>
                <div class="help-text">El código no puede ser modificado</div>
            </div>

            <div class="form-group">
                <label for="nombre">Nombre del Proyecto <span class="required">*</span></label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($proyecto['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($proyecto['descripcion'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="responsable_id">Responsable <span class="required">*</span></label>
                <select id="responsable_id" name="responsable_id" required>
                    <option value="">-- Seleccionar responsable --</option>
                    <?php
                    try {
                        $sql = "SELECT persona_id, nombre FROM personas WHERE activo = 1 ORDER BY nombre";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = ($row['persona_id'] == $proyecto['responsable_id']) ? 'selected' : '';
                            echo '<option value="' . $row['persona_id'] . '" ' . $selected . '>' . htmlspecialchars($row['nombre']) . '</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option value="">Error al cargar personas</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="proyecto_padre_id">Proyecto Padre (Opcional)</label>
                <select id="proyecto_padre_id" name="proyecto_padre_id">
                    <option value="">-- Ninguno --</option>
                    <?php
                    try {
                        $sql = "SELECT proyecto_id, codigo, nombre FROM proyectos WHERE proyecto_id != ? ORDER BY codigo";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$proyecto_id]);
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = ($row['proyecto_id'] == $proyecto['proyecto_padre_id']) ? 'selected' : '';
                            echo '<option value="' . $row['proyecto_id'] . '" ' . $selected . '>[' . htmlspecialchars($row['codigo']) . '] ' . htmlspecialchars($row['nombre']) . '</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option value="">Error al cargar proyectos</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha_inicio">Fecha de Inicio <span class="required">*</span></label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?php echo htmlspecialchars($proyecto['fecha_inicio']); ?>" required>
            </div>

            <div class="form-group">
                <label for="fecha_fin_estimada">Fecha de Fin Estimada <span class="required">*</span></label>
                <input type="date" id="fecha_fin_estimada" name="fecha_fin_estimada" value="<?php echo htmlspecialchars($proyecto['fecha_fin_estimada']); ?>" required>
            </div>

            <div class="form-group">
                <label for="estado">Estado <span class="required">*</span></label>
                <select id="estado" name="estado" required>
                    <option value="Activo" <?php echo ($proyecto['estado'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="Pausa" <?php echo ($proyecto['estado'] == 'Pausa') ? 'selected' : ''; ?>>Pausa</option>
                    <option value="Finalizado" <?php echo ($proyecto['estado'] == 'Finalizado') ? 'selected' : ''; ?>>Finalizado</option>
                </select>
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
