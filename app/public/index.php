<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Proyectos y Tareas</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 50px 40px;
            max-width: 800px;
            width: 100%;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 15px;
            font-size: 2.5em;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 50px;
            font-size: 1.1em;
        }
        
        .menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 35px 25px;
            border: 2px solid #0066cc;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .menu-item:hover {
            background: #0066cc;
            color: white;
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 102, 204, 0.3);
        }
        
        .menu-item i {
            font-size: 2.5em;
            margin-bottom: 15px;
            color: #0066cc;
        }
        
        .menu-item:hover i {
            color: white;
        }
        
        .menu-item span {
            font-weight: bold;
            font-size: 1.1em;
            text-align: center;
        }
        
        .info-box {
            background: #e3f2fd;
            border-left: 5px solid #0066cc;
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            color: #333;
            line-height: 1.8;
        }
        
        .info-box strong {
            color: #0066cc;
            display: block;
            margin-bottom: 10px;
        }
        
        .features {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .features li {
            margin: 8px 0;
            margin-left: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-project-diagram"></i> Gestión de Proyectos</h1>
        <p class="subtitle">Sistema integral de proyectos, tareas y asignaciones</p>
        
        <div class="menu">
            <a href="../personas/list.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Personas</span>
            </a>
            <a href="../proyectos/list.php" class="menu-item">
                <i class="fas fa-project-diagram"></i>
                <span>Proyectos</span>
            </a>
            <a href="../tareas/list.php" class="menu-item">
                <i class="fas fa-tasks"></i>
                <span>Tareas</span>
            </a>
            <a href="../asignaciones/list.php" class="menu-item">
                <i class="fas fa-user-check"></i>
                <span>Asignaciones</span>
            </a>
        </div>
        
        <div class="info-box">
            <strong>Bienvenido al sistema</strong>
            Desde aquí puedes gestionar:
            <ul class="features">
                <li><strong>Personas:</strong> Equipo de trabajo y responsables</li>
                <li><strong>Proyectos:</strong> Crear proyectos con dependencias</li>
                <li><strong>Tareas:</strong> Tareas con fecha límite o recurrentes</li>
                <li><strong>Asignaciones:</strong> Asignar tareas a personas con porcentaje de dedicación</li>
            </ul>
        </div>
    </div>
</body>
</html>
