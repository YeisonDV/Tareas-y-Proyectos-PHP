<?php
require_once '../config/conexion.php';

try {
    $stmt = $conn->query("SELECT * FROM personas ORDER BY nombre");
    $personas = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personas - Gestión de Proyectos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #0066cc;
            color: white;
        }
        
        .btn-primary:hover {
            background: #004a99;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 0.9em;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
            padding: 6px 12px;
            font-size: 0.9em;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: bold;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .acciones {
            display: flex;
            gap: 8px;
        }
        
        .empty {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            background: #e3f2fd;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-users"></i> Personas</h1>
            <div>
                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Persona</a>
                <a href="../public/index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Inicio</a>
            </div>
        </div>
        
        <?php if (empty($personas)): ?>
            <div class="empty">
                <i class="fas fa-inbox" style="font-size: 3em; color: #ccc; margin-bottom: 20px;"></i>
                <p>No hay personas registradas</p>
                <a href="create.php" class="btn btn-primary" style="margin-top: 20px;"><i class="fas fa-plus"></i> Crear primera persona</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Departamento</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($personas as $p): ?>
                    <tr>
                        <td><?php echo $p["persona_id"]; ?></td>
                        <td><?php echo htmlspecialchars($p["nombre"]); ?></td>
                        <td><?php echo htmlspecialchars($p["email"]); ?></td>
                        <td><?php echo htmlspecialchars($p["telefono"] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($p["departamento"] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($p["rol"] ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge" style="background: <?php echo $p['activo'] ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $p['activo'] ? '#155724' : '#721c24'; ?>">
                                <?php echo $p['activo'] ? 'Activo' : 'Inactivo'; ?>
                            </span>
                        </td>
                        <td class="acciones">
                            <a href="edit.php?id=<?php echo $p["persona_id"]; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
                            <a href="delete.php?id=<?php echo $p["persona_id"]; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
