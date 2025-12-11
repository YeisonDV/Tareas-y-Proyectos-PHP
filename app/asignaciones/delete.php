<?php
require_once '../config/conexion.php';

if (!isset($_GET['id'])) {
    header('Location: list.php');
    exit;
}

try {
    $asignacion_id = (int)$_GET['id'];

    $sql = "DELETE FROM asignaciones WHERE asignacion_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$asignacion_id]);

    header('Location: list.php?mensaje=Asignación eliminada exitosamente');
    exit;

} catch (PDOException $e) {
    header('Location: list.php?error=' . urlencode('No se pudo eliminar la asignación: ' . $e->getMessage()));
    exit;
}
?>
