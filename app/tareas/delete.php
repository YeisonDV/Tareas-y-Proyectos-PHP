<?php
require_once '../config/conexion.php';

if (!isset($_GET['id'])) {
    header('Location: list.php');
    exit;
}

try {
    $tarea_id = (int)$_GET['id'];

    $sql = "DELETE FROM tareas WHERE tarea_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$tarea_id]);

    header('Location: list.php?mensaje=Tarea eliminada exitosamente');
    exit;

} catch (PDOException $e) {
    header('Location: list.php?error=' . urlencode('No se pudo eliminar la tarea: ' . $e->getMessage()));
    exit;
}
?>
