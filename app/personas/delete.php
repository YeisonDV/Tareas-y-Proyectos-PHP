<?php
require_once '../config/conexion.php';

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("DELETE FROM personas WHERE persona_id = :id");
    $stmt->execute(['id' => $id]);
    
    header("Location: list.php?msg=deleted");
    exit;
} catch (PDOException $e) {
    die("Error al eliminar: " . $e->getMessage());
}
?>
