<?php
require_once 'config/conexion.php';

// Test productos
try {
    $stmt = $pdo->query("SELECT * FROM productos LIMIT 1");
    $result = $stmt->fetch();
    echo json_encode([
        'status' => 'ok',
        'productos' => 'conectado',
        'sample' => $result
    ]);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>
