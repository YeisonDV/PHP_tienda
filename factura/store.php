<?php
include "../config/conexion.php";

if (empty($_POST['cliente_id'])) {
    die("Error: Debes seleccionar un cliente.");
}

try {
    $sql = "INSERT INTO factura (cliente_id, fecha, total) VALUES (:cliente_id, NOW(), 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cliente_id' => $_POST['cliente_id']]);
    
    $factura_id = $pdo->lastInsertId();
    
    header("Location: view.php?id=" . $factura_id);
    exit;
} catch (PDOException $e) {
    die("Error al crear factura: " . $e->getMessage());
}
?>
