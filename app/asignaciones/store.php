<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}

try {
    $tarea_id = (int)($_POST['tarea_id'] ?? 0);
    $persona_id = (int)($_POST['persona_id'] ?? 0);
    $porcentaje_dedicacion = (int)($_POST['porcentaje_dedicacion'] ?? 0);
    $estado_asignacion = htmlspecialchars($_POST['estado_asignacion'] ?? 'Asignada');

    // Validaciones
    if (empty($tarea_id) || empty($persona_id)) {
        throw new Exception('Los campos obligatorios no pueden estar vacíos');
    }

    if ($porcentaje_dedicacion < 0 || $porcentaje_dedicacion > 100) {
        throw new Exception('El porcentaje de dedicación debe estar entre 0 y 100');
    }

    // Verificar que no exista asignación duplicada
    $checkSql = "SELECT COUNT(*) FROM asignaciones WHERE tarea_id = ? AND persona_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([$tarea_id, $persona_id]);
    if ($checkStmt->fetchColumn() > 0) {
        throw new Exception('Esta persona ya está asignada a esta tarea');
    }

    $sql = "INSERT INTO asignaciones (tarea_id, persona_id, porcentaje_dedicacion, estado_asignacion)
            VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $tarea_id,
        $persona_id,
        $porcentaje_dedicacion,
        $estado_asignacion
    ]);

    header('Location: list.php?mensaje=Asignación creada exitosamente');
    exit;

} catch (Exception $e) {
    header('Location: create.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>
