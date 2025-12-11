<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

try {
    $proyecto_id = (int)($_POST['proyecto_id'] ?? 0);
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
    $responsable_id = (int)($_POST['responsable_id'] ?? 0);
    $proyecto_padre_id = !empty($_POST['proyecto_padre_id']) ? (int)$_POST['proyecto_padre_id'] : null;
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin_estimada = $_POST['fecha_fin_estimada'] ?? '';
    $estado = htmlspecialchars($_POST['estado'] ?? 'Activo');

    if (empty($proyecto_id) || empty($nombre) || empty($responsable_id) || empty($fecha_inicio) || empty($fecha_fin_estimada)) {
        throw new Exception('Los campos obligatorios no pueden estar vacíos');
    }

    if (strtotime($fecha_fin_estimada) < strtotime($fecha_inicio)) {
        throw new Exception('La fecha de fin estimada no puede ser menor a la fecha de inicio');
    }

    // No permitir que un proyecto sea su propio padre
    if ($proyecto_padre_id == $proyecto_id) {
        throw new Exception('Un proyecto no puede ser su propio padre');
    }

    $sql = "UPDATE proyectos 
            SET nombre = ?, descripcion = ?, responsable_id = ?, proyecto_padre_id = ?, 
                fecha_inicio = ?, fecha_fin_estimada = ?, estado = ?
            WHERE proyecto_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $nombre,
        $descripcion,
        $responsable_id,
        $proyecto_padre_id,
        $fecha_inicio,
        $fecha_fin_estimada,
        $estado,
        $proyecto_id
    ]);

    header('Location: list.php?mensaje=Proyecto actualizado exitosamente');
    exit;

} catch (Exception $e) {
    header('Location: edit.php?id=' . $_POST['proyecto_id'] . '&error=' . urlencode($e->getMessage()));
    exit;
}
?>
