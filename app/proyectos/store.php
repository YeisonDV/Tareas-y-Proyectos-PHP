<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: create.php');
    exit;
}

try {
    $codigo = htmlspecialchars($_POST['codigo'] ?? '');
    $nombre = htmlspecialchars($_POST['nombre'] ?? '');
    $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
    $responsable_id = (int)($_POST['responsable_id'] ?? 0);
    $proyecto_padre_id = !empty($_POST['proyecto_padre_id']) ? (int)$_POST['proyecto_padre_id'] : null;
    $fecha_inicio = $_POST['fecha_inicio'] ?? '';
    $fecha_fin_estimada = $_POST['fecha_fin_estimada'] ?? '';
    $estado = htmlspecialchars($_POST['estado'] ?? 'Activo');

    // Validaciones
    if (empty($codigo) || empty($nombre) || empty($responsable_id) || empty($fecha_inicio) || empty($fecha_fin_estimada)) {
        throw new Exception('Los campos obligatorios no pueden estar vacíos');
    }

    if (strtotime($fecha_fin_estimada) < strtotime($fecha_inicio)) {
        throw new Exception('La fecha de fin estimada no puede ser menor a la fecha de inicio');
    }

    // Verificar si el código ya existe
    $checkSql = "SELECT COUNT(*) FROM proyectos WHERE codigo = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute([$codigo]);
    if ($checkStmt->fetchColumn() > 0) {
        throw new Exception('El código del proyecto ya existe');
    }

    $sql = "INSERT INTO proyectos (codigo, nombre, descripcion, responsable_id, proyecto_padre_id, fecha_inicio, fecha_fin_estimada, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $codigo,
        $nombre,
        $descripcion,
        $responsable_id,
        $proyecto_padre_id,
        $fecha_inicio,
        $fecha_fin_estimada,
        $estado
    ]);

    header('Location: list.php?mensaje=Proyecto creado exitosamente');
    exit;

} catch (Exception $e) {
    header('Location: create.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>
