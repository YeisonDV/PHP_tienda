<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda PHP - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
            font-size: 1.1em;
        }
        
        .menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px;
            border: 2px solid #667eea;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .menu-item:hover {
            background: #667eea;
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .menu-item i {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .menu-item span {
            font-weight: bold;
            font-size: 1.1em;
        }
        
        .info {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 4px;
            margin-top: 30px;
            color: #333;
            line-height: 1.6;
        }
        
        .info strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> Tienda PHP</h1>
        <p class="subtitle">Sistema de Gestión de Inventario</p>
        
        <div class="menu">
            <a href="../productos/list.php" class="menu-item">
                <i class="fas fa-box"></i>
                <span>Productos</span>
            </a>
            <a href="../categorias/list.php" class="menu-item">
                <i class="fas fa-tags"></i>
                <span>Categorías</span>
            </a>
            <a href="../clientes/list.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Clientes</span>
            </a>
            <a href="../factura/list.php" class="menu-item">
                <i class="fas fa-file-invoice"></i>
                <span>Facturas</span>
            </a>
        </div>
        
        <div class="info">
            <strong><i class="fas fa-info-circle"></i> Bienvenido al sistema</strong><br>
            Desde aquí puedes gestionar todos los aspectos de tu tienda:
            productos, categorías, clientes y facturas.
        </div>
    </div>
</body>
</html>