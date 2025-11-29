<?php
include "../config/conexion.php";

try {
    $stmt = $pdo->query("SELECT id, nombre FROM clientes ORDER BY nombre");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener clientes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Factura - Tienda PHP</title>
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
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        button, a.btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
        }
        
        button {
            background: #667eea;
            color: white;
            font-size: 1em;
        }
        
        button:hover {
            background: #5568d3;
        }
        
        a.btn {
            background: #f0f0f0;
            color: #333;
        }
        
        a.btn:hover {
            background: #e0e0e0;
        }
        
        .info {
            background: #e3f2fd;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧾 Nueva Factura</h1>

        <div class="info">
            <strong>ℹ️ Información:</strong><br>
            Selecciona un cliente para crear una nueva factura. Después podrás agregar productos.
        </div>

        <form action="store.php" method="POST">
            <div class="form-group">
                <label for="cliente_id">Cliente</label>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">-- Selecciona un cliente --</option>
                    <?php foreach($clientes as $cl): ?>
                    <option value="<?php echo $cl["id"]; ?>"><?php echo htmlspecialchars($cl["nombre"]); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="buttons">
                <button type="submit"><i class="fas fa-plus"></i> Crear Factura</button>
                <a href="list.php" class="btn"><i class="fas fa-times"></i> Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
