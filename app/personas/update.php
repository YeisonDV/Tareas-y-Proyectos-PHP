<?php
require_once '../config/conexion.php';

if (empty($_POST['id']) || empty($_POST['nombre']) || empty($_POST['email'])) {
    die("Error: Datos incompletos.");
}

try {
    $sql = "UPDATE personas 
            SET nombre = :nombre, email = :email, telefono = :telefono, 
                departamento = :departamento, rol = :rol 
            WHERE persona_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':nombre' => htmlspecialchars($_POST['nombre']),
        ':email' => htmlspecialchars($_POST['email']),
        ':telefono' => htmlspecialchars($_POST['telefono'] ?? ''),
        ':departamento' => htmlspecialchars($_POST['departamento'] ?? ''),
        ':rol' => htmlspecialchars($_POST['rol'] ?? ''),
        ':id' => $_POST['id']
    ]);
    
    header("Location: list.php?msg=updated");
    exit;
} catch (PDOException $e) {
    die("Error al actualizar: " . $e->getMessage());
}
?>
