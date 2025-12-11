<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}

try {
    $codigo = htmlspecialchars($_POST['codigo'] ?? '');
    $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
    $proyecto_id = (int)($_POST['proyecto_id'] ?? 0);
    $prioridad = htmlspecialchars($_POST['prioridad'] ?? 'Media');
    $estado = htmlspecialchars($_POST['estado'] ?? 'Pendiente');
    $se_repite = isset($_POST['se_repite']) ? 1 : 0;
    $dia_semana_repeticion = !empty($_POST['dia_semana_repeticion']) ? (int)$_POST['dia_semana_repeticion'] : null;
    $fecha_limite = !empty($_POST['fecha_limite']) ? $_POST['fecha_limite'] : null;

    // Validaciones
    if (empty($codigo) || empty($descripcion) || empty($proyecto_id)) {
        throw new Exception('Los campos obligatorios no pueden estar vacíos');
    }

    if ($se_repite && $dia_semana_repeticion === null) {
        throw new Exception('Si la tarea se repite, debe indicar el día de la semana');
    }

    if (!$se_repite && empty($fecha_limite)) {
        throw new Exception('Si la tarea no se repite, debe indicar una fecha límite');
    }

    // Verificar si el código ya existe
    $checkSql = "SELECT COUNT(*) FROM tareas WHERE codigo = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([$codigo]);
    if ($checkStmt->fetchColumn() > 0) {
        throw new Exception('El código de la tarea ya existe');
    }

    $sql = "INSERT INTO tareas (codigo, descripcion, proyecto_id, prioridad, estado, se_repite, dia_semana_repeticion, fecha_limite)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $codigo,
        $descripcion,
        $proyecto_id,
        $prioridad,
        $estado,
        $se_repite,
        $dia_semana_repeticion,
        $fecha_limite
    ]);

    header('Location: list.php?mensaje=Tarea creada exitosamente');
    exit;

} catch (Exception $e) {
    header('Location: create.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>
