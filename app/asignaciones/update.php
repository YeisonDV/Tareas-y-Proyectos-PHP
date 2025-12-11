<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

try {
    $asignacion_id = (int)($_POST['asignacion_id'] ?? 0);
    $porcentaje_dedicacion = (int)($_POST['porcentaje_dedicacion'] ?? 0);
    $estado_asignacion = htmlspecialchars($_POST['estado_asignacion'] ?? 'Asignada');

    if (empty($asignacion_id)) {
        throw new Exception('Asignación no especificada');
    }

    if ($porcentaje_dedicacion < 0 || $porcentaje_dedicacion > 100) {
        throw new Exception('El porcentaje de dedicación debe estar entre 0 y 100');
    }

    $sql = "UPDATE asignaciones 
            SET porcentaje_dedicacion = ?, estado_asignacion = ?
            WHERE asignacion_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $porcentaje_dedicacion,
        $estado_asignacion,
        $asignacion_id
    ]);

    header('Location: list.php?mensaje=Asignación actualizada exitosamente');
    exit;

} catch (Exception $e) {
    header('Location: edit.php?id=' . $_POST['asignacion_id'] . '&error=' . urlencode($e->getMessage()));
    exit;
}
?>
