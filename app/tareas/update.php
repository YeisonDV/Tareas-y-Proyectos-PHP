<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

try {
    $tarea_id = (int)($_POST['tarea_id'] ?? 0);
    $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
    $proyecto_id = (int)($_POST['proyecto_id'] ?? 0);
    $prioridad = htmlspecialchars($_POST['prioridad'] ?? 'Media');
    $estado = htmlspecialchars($_POST['estado'] ?? 'Pendiente');
    $se_repite = isset($_POST['se_repite']) ? 1 : 0;
    $dia_semana_repeticion = !empty($_POST['dia_semana_repeticion']) ? (int)$_POST['dia_semana_repeticion'] : null;
    $fecha_limite = !empty($_POST['fecha_limite']) ? $_POST['fecha_limite'] : null;

    if (empty($tarea_id) || empty($descripcion) || empty($proyecto_id)) {
        throw new Exception('Los campos obligatorios no pueden estar vacíos');
    }

    if ($se_repite && $dia_semana_repeticion === null) {
        throw new Exception('Si la tarea se repite, debe indicar el día de la semana');
    }

    if (!$se_repite && empty($fecha_limite)) {
        throw new Exception('Si la tarea no se repite, debe indicar una fecha límite');
    }

    $sql = "UPDATE tareas 
            SET descripcion = ?, proyecto_id = ?, prioridad = ?, estado = ?, 
                se_repite = ?, dia_semana_repeticion = ?, fecha_limite = ?
            WHERE tarea_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $descripcion,
        $proyecto_id,
        $prioridad,
        $estado,
        $se_repite,
        $dia_semana_repeticion,
        $fecha_limite,
        $tarea_id
    ]);

    header('Location: list.php?mensaje=Tarea actualizada exitosamente');
    exit;

} catch (Exception $e) {
    header('Location: edit.php?id=' . $_POST['tarea_id'] . '&error=' . urlencode($e->getMessage()));
    exit;
}
?>
