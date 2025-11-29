<?php
include "../config/conexion.php";

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = $_GET['id'];

try {
    // Obtener datos de la factura
    $stmt = $pdo->prepare("
        SELECT f.id, f.fecha, f.total, f.cliente_id, c.nombre as cliente_nombre, c.email, c.telefono
        FROM factura f
        LEFT JOIN clientes c ON f.cliente_id = c.id
        WHERE f.id = :id
    ");
    $stmt->execute(['id' => $id]);
    $factura = $stmt->fetch();
    
    if (!$factura) {
        header("Location: list.php");
        exit;
    }
    
    // Obtener detalles de la factura
    $stmt = $pdo->prepare("
        SELECT df.id, df.producto_id, df.cantidad, df.precio, df.subtotal, p.nombre
        FROM detalle_factura df
        LEFT JOIN productos p ON df.producto_id = p.id
        WHERE df.factura_id = :factura_id
    ");
    $stmt->execute(['factura_id' => $id]);
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener productos disponibles
    $stmt = $pdo->query("SELECT id, nombre, precio FROM productos ORDER BY nombre");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Factura - Tienda PHP</title>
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
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        
        .factura-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        
        .info-group {
            margin-bottom: 15px;
        }
        
        .info-label {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #333;
            font-weight: bold;
            font-size: 1.1em;
        }
        
        .form-group {
            margin-bottom: 15px;
            display: grid;
            grid-template-columns: 1fr 100px 150px auto;
            gap: 10px;
            align-items: end;
        }
        
        select, input {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 0.95em;
        }
        
        select:focus, input:focus {
            outline: none;
            border-color: #667eea;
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
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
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
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .total {
            font-weight: bold;
            font-size: 1.2em;
            color: #667eea;
        }
        
        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .empty {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧾 Factura #<?php echo htmlspecialchars($factura["id"]); ?></h1>
        
        <div class="factura-info">
            <div>
                <div class="info-group">
                    <div class="info-label">Cliente</div>
                    <div class="info-value"><?php echo htmlspecialchars($factura["cliente_nombre"]); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($factura["email"] ?? 'N/A'); ?></div>
                </div>
            </div>
            <div>
                <div class="info-group">
                    <div class="info-label">Fecha</div>
                    <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($factura["fecha"])); ?></div>
                </div>
                <div class="info-group">
                    <div class="info-label">Total</div>
                    <div class="info-value total">$<?php echo number_format($factura["total"], 2); ?></div>
                </div>
            </div>
        </div>
        
        <h3>Agregar Producto</h3>
        <form action="../detalle_factura/store.php" method="POST" style="margin-bottom: 30px;">
            <input type="hidden" name="factura_id" value="<?php echo $factura["id"]; ?>">
            
            <div class="form-group">
                <select name="producto_id" required>
                    <option value="">-- Selecciona un producto --</option>
                    <?php foreach($productos as $p): ?>
                    <option value="<?php echo $p["id"]; ?>" data-precio="<?php echo $p["precio"]; ?>">
                        <?php echo htmlspecialchars($p["nombre"]); ?> ($<?php echo number_format($p["precio"], 2); ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="cantidad" min="1" value="1" placeholder="Cantidad">
                <input type="number" name="precio" readonly placeholder="Precio" step="0.01">
                <button type="submit" class="btn btn-success"><i class="fas fa-plus"></i> Agregar</button>
            </div>
        </form>
        
        <h3>Detalles</h3>
        <?php if (empty($detalles)): ?>
            <div class="empty">
                <p>No hay productos agregados a esta factura</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($detalles as $d): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($d["nombre"]); ?></td>
                        <td><?php echo $d["cantidad"]; ?></td>
                        <td>$<?php echo number_format($d["precio"], 2); ?></td>
                        <td>$<?php echo number_format($d["subtotal"], 2); ?></td>
                        <td>
                            <a href="../detalle_factura/delete.php?id=<?php echo $d["id"]; ?>&factura_id=<?php echo $factura["id"]; ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash"></i> Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <div class="buttons">
            <a href="list.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
    </div>
    
    <script>
        // Script para actualizar el precio cuando se selecciona un producto
        document.querySelector('select[name="producto_id"]').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            const precio = option.getAttribute('data-precio');
            document.querySelector('input[name="precio"]').value = precio || '';
        });
    </script>
</body>
</html>
