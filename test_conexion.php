<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Conexión - Tienda PHP</title>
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
            max-width: 700px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .test-section {
            margin-bottom: 25px;
            padding: 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
        }
        
        .test-section h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        
        .test-result {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            background: #f0f0f0;
            border-left: 4px solid #667eea;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s;
            text-align: center;
            margin-top: 20px;
        }
        
        .btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test Conexión Base de Datos</h1>
        
        <?php
        require_once 'config/conexion.php';
        
        $todas_ok = true;
        
        // Test 1: Conexión
        echo '<div class="test-section success">';
        echo '<h3>✓ 1. Conexión a MySQL</h3>';
        echo '<div class="test-result">Conexión exitosa con PDO</div>';
        echo '</div>';
        
        // Test 2: Base de datos
        echo '<div class="test-section">';
        try {
            $stmt = $pdo->query("SELECT DATABASE()");
            $db = $stmt->fetch();
            echo '<div class="test-section success">';
            echo '<h3>✓ 2. Base de Datos</h3>';
            echo '<div class="test-result">Base de datos: <strong>' . htmlspecialchars($db[0]) . '</strong></div>';
            echo '</div>';
        } catch (Exception $e) {
            $todas_ok = false;
            echo '<div class="test-section error">';
            echo '<h3>✗ 2. Base de Datos</h3>';
            echo '<div class="test-result">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            echo '</div>';
        }
        
        // Test 3: Tablas
        $tablas = ['categorias', 'productos', 'clientes', 'factura', 'detalle_factura'];
        echo '<div class="test-section">';
        echo '<h3>3. Tablas Requeridas</h3>';
        
        foreach ($tablas as $tabla) {
            try {
                $stmt = $pdo->query("SELECT COUNT(*) FROM $tabla");
                $count = $stmt->fetchColumn();
                echo '<div class="test-result" style="border-left-color: #28a745; background: #d4edda;">';
                echo '✓ <strong>' . htmlspecialchars($tabla) . '</strong> (' . $count . ' registros)';
                echo '</div>';
            } catch (Exception $e) {
                $todas_ok = false;
                echo '<div class="test-result" style="border-left-color: #dc3545; background: #f8d7da;">';
                echo '✗ <strong>' . htmlspecialchars($tabla) . '</strong> - No existe';
                echo '</div>';
            }
        }
        echo '</div>';
        
        // Test 4: Datos de ejemplo
        echo '<div class="test-section">';
        echo '<h3>4. Datos de Ejemplo</h3>';
        
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as productos FROM productos");
            $prod = $stmt->fetch()['productos'];
            
            $stmt = $pdo->query("SELECT COUNT(*) as clientes FROM clientes");
            $clientes = $stmt->fetch()['clientes'];
            
            $stmt = $pdo->query("SELECT COUNT(*) as categorias FROM categorias");
            $cats = $stmt->fetch()['categorias'];
            
            echo '<div class="test-result">';
            echo '✓ Productos: ' . $prod . '<br>';
            echo '✓ Clientes: ' . $clientes . '<br>';
            echo '✓ Categorías: ' . $cats;
            echo '</div>';
        } catch (Exception $e) {
            echo '<div class="test-result" style="border-left-color: #dc3545;">';
            echo '✗ Error al contar datos: ' . htmlspecialchars($e->getMessage());
            echo '</div>';
        }
        echo '</div>';
        
        // Resumen
        if ($todas_ok) {
            echo '<div class="test-section success">';
            echo '<h3>✓ ¡Todo está funcionando correctamente!</h3>';
            echo '<p>Puedes comenzar a navegar en la aplicación.</p>';
            echo '<a href="public/index.php" class="btn">Ir al Dashboard →</a>';
            echo '</div>';
        } else {
            echo '<div class="test-section error">';
            echo '<h3>✗ Hay algunos problemas</h3>';
            echo '<p>Revisa los errores anteriores e intenta de nuevo.</p>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
