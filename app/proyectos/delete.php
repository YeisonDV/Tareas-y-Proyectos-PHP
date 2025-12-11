<?php
require_once '../config/conexion.php';

if (!isset($_GET['id'])) {
    header('Location: list.php');
    exit;
}

try {
    $proyecto_id = (int)$_GET['id'];

    $sql = "DELETE FROM proyectos WHERE proyecto_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$proyecto_id]);

    header('Location: list.php?mensaje=Proyecto eliminado exitosamente');
    exit;

} catch (PDOException $e) {
    header('Location: list.php?error=' . urlencode('No se pudo eliminar el proyecto: ' . $e->getMessage()));
    exit;
}
?>
