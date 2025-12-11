<?php
require_once '../config/conexion.php';
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyectos - Gestión de Proyectos y Tareas</title>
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
        .badge-activo {
            background: #d4edda;
            color: #155724;
        }
        .badge-pausa {
            background: #fff3cd;
            color: #856404;
        }
        .badge-finalizado {
            background: #d1ecf1;
            color: #0c5460;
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
            <h1><i class="fas fa-project-diagram"></i> Gestión de Proyectos</h1>
            <a href="create.php" class="btn-create">
                <i class="fas fa-plus"></i> Nuevo Proyecto
            </a>
        </div>

        <?php
        try {
            $sql = "SELECT p.*, pe.nombre as responsable_nombre, pp.codigo as padre_codigo, pp.nombre as padre_nombre
                    FROM proyectos p
                    LEFT JOIN personas pe ON p.responsable_id = pe.persona_id
                    LEFT JOIN proyectos pp ON p.proyecto_padre_id = pp.proyecto_id
                    ORDER BY p.codigo";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($proyectos)) {
                echo '<div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No hay proyectos registrados</p>
                      </div>';
            } else {
                echo '<table>
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Responsable</th>
                                <th>Proyecto Padre</th>
                                <th>Estado</th>
                                <th>Inicio</th>
                                <th>Fin Estimada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>';

                foreach ($proyectos as $p) {
                    $estadoClass = 'badge-' . strtolower($p['estado']);
                    echo '<tr>
                            <td><strong>' . htmlspecialchars($p['codigo']) . '</strong></td>
                            <td>' . htmlspecialchars($p['nombre']) . '</td>
                            <td>' . htmlspecialchars($p['responsable_nombre'] ?? 'Sin asignar') . '</td>
                            <td>' . htmlspecialchars($p['padre_nombre'] ?? '-') . '</td>
                            <td><span class="badge ' . $estadoClass . '">' . htmlspecialchars($p['estado']) . '</span></td>
                            <td>' . htmlspecialchars($p['fecha_inicio']) . '</td>
                            <td>' . htmlspecialchars($p['fecha_fin_estimada'] ?? '-') . '</td>
                            <td>
                                <div class="actions">
                                    <a href="edit.php?id=' . $p['proyecto_id'] . '" class="btn-sm btn-edit">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="delete.php?id=' . $p['proyecto_id'] . '" class="btn-sm btn-delete" onclick="return confirm(\'¿Confirmar eliminación?\')">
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
            echo '<div class="error">Error al obtener proyectos: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
    </div>
</body>
</html>
