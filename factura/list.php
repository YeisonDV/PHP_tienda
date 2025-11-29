<?php
include "../config/conexion.php";

try {
    $stmt = $pdo->query("
        SELECT f.id, f.fecha, f.total, c.nombre as cliente_nombre
        FROM factura f
        LEFT JOIN clientes c ON f.cliente_id = c.id
        ORDER BY f.fecha DESC
    ");
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener facturas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturas - Tienda PHP</title>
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
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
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
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
            padding: 5px 15px;
            font-size: 0.9em;
        }
        
        .btn-info:hover {
            background: #138496;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 5px 15px;
            font-size: 0.9em;
        }
        
        .btn-danger:hover {
            background: #c82333;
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
            gap: 10px;
        }
        
        .empty {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-file-invoice"></i> Facturas</h1>
            <div>
                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Factura</a>
                <a href="../public/index.php" class="btn btn-secondary"><i class="fas fa-home"></i> Inicio</a>
            </div>
        </div>
        
        <?php if (empty($facturas)): ?>
            <div class="empty">
                <p>No hay facturas registradas</p>
                <p><a href="create.php" class="btn btn-primary">Crear primera factura</a></p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($facturas as $f): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($f["id"]); ?></td>
                        <td><?php echo htmlspecialchars($f["cliente_nombre"] ?? 'N/A'); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($f["fecha"])); ?></td>
                        <td>$<?php echo number_format($f["total"], 2); ?></td>
                        <td class="acciones">
                            <a href="view.php?id=<?php echo $f["id"]; ?>" class="btn btn-info"><i class="fas fa-eye"></i> Ver</a>
                            <a href="delete.php?id=<?php echo $f["id"]; ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar esta factura?')"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
