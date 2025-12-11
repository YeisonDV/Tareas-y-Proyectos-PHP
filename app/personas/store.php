<?php
require_once '../config/conexion.php';

if (empty($_POST['nombre']) || empty($_POST['email'])) {
    die("Error: Nombre y email son obligatorios.");
}

try {
    $sql = "INSERT INTO personas (nombre, email, telefono, departamento, rol) 
            VALUES (:nombre, :email, :telefono, :departamento, :rol)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => htmlspecialchars($_POST['nombre']),
        ':email' => htmlspecialchars($_POST['email']),
        ':telefono' => htmlspecialchars($_POST['telefono'] ?? ''),
        ':departamento' => htmlspecialchars($_POST['departamento'] ?? ''),
        ':rol' => htmlspecialchars($_POST['rol'] ?? '')
    ]);
    
    header("Location: list.php?msg=success");
    exit;
} catch (PDOException $e) {
    die("Error al guardar: " . $e->getMessage());
}
?>
