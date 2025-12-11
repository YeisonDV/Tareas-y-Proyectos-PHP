<?php
/**
 * Configuración de Conexión a Base de Datos
 * Base de datos: gestion_proyectos
 */

$dsn = 'mysql:host=localhost;dbname=gestion_proyectos;charset=utf8mb4';
$usuario = 'root';
$contrasena = '';

try {
    $GLOBALS['conn'] = new PDO($dsn, $usuario, $contrasena);
    $GLOBALS['conn']->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $GLOBALS['conn']->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn = $GLOBALS['conn']; // Alias para compatibilidad
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}
?>
