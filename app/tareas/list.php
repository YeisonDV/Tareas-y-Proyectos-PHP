<?php
require_once '../config/conexion.php';
$tareas_list = true; // Bandera para mantener PHP abierto
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tareas - Gestión de Proyectos y Tareas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0d1b2a 0%, #1a3a52 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #004c97;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #333;
            font-size: 28px;
        }
        .btn-create {
            background: linear-gradient(135deg, #0066cc 0%, #004a99 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            transition: transform 0.2s;
        }
        .btn-create:hover {
            transform: translateY(-2px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        th {
            background: #f5f5f5;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pendiente {
            background: #fff3cd;
            color: #856404;
        }
        .badge-en-progreso {
            background: #d1ecf1;
            color: #0c5460;
        }
        .badge-completada {
            background: #d4edda;
            color: #155724;
        }
        .priority-baja {
            color: #28a745;
        }
        .priority-media {
            color: #ffc107;
        }
        .priority-alta {
            color: #dc3545;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .btn-sm {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-edit {
            background: #007bff;
            color: white;
        }
        .btn-edit:hover {
            background: #0056b3;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0066cc;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../public/index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Volver al Dashboard
        </a>

        <div class="header">
            <h1><i class="fas fa-tasks"></i> Gestión de Tareas</h1>
            <a href="create.php" class="btn-create">
                <i class="fas fa-plus"></i> Nueva Tarea
            </a>
        </div>

        <?php
        try {
            $sql = "SELECT t.*, p.nombre as proyecto_nombre, p.codigo as proyecto_codigo
                    FROM tareas t
                    LEFT JOIN proyectos p ON t.proyecto_id = p.proyecto_id
                    ORDER BY t.fecha_limite ASC, t.prioridad DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($tareas)) {
                echo '<div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <p>No hay tareas registradas</p>
                      </div>';
            } else {
                echo '<table>
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Descripción</th>
                                <th>Proyecto</th>
                                <th>Prioridad</th>
                                <th>Estado</th>
                                <th>Fecha Límite</th>
                                <th>Recurrente</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>';

                foreach ($tareas as $t) {
                    $estadoClass = 'badge-' . str_replace('-', '', strtolower($t['estado']));
                    $priorityClass = 'priority-' . strtolower($t['prioridad']);
                    $recurrente = $t['se_repite'] ? 'Sí' : 'No';
                    
                    echo '<tr>
                            <td><strong>' . htmlspecialchars($t['codigo']) . '</strong></td>
                            <td>' . htmlspecialchars($t['descripcion']) . '</td>
                            <td>[' . htmlspecialchars($t['proyecto_codigo']) . '] ' . htmlspecialchars($t['proyecto_nombre']) . '</td>
                            <td><span class="' . $priorityClass . '"><i class="fas fa-arrow-up"></i> ' . htmlspecialchars($t['prioridad']) . '</span></td>
                            <td><span class="badge ' . $estadoClass . '">' . htmlspecialchars($t['estado']) . '</span></td>
                            <td>' . htmlspecialchars($t['fecha_limite'] ?? 'Sin fecha') . '</td>
                            <td>' . $recurrente . '</td>
                            <td>
                                <div class="actions">
                                    <a href="edit.php?id=' . $t['tarea_id'] . '" class="btn-sm btn-edit">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="delete.php?id=' . $t['tarea_id'] . '" class="btn-sm btn-delete" onclick="return confirm(\'¿Confirmar eliminación?\')">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>';
                }

                echo '</tbody>
                      </table>';
            }
        } catch (PDOException $e) {
            echo '<div class="error">Error al obtener tareas: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
    </div>
</body>
</html>
