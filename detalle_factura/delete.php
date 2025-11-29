<?php
include "../config/conexion.php";

if (!isset($_GET['id']) || !isset($_GET['factura_id'])) {
    die("Error: Datos incompletos.");
}

$id = $_GET['id'];
$factura_id = $_GET['factura_id'];

try {
    // Obtener el subtotal antes de eliminar
    $stmt = $pdo->prepare("SELECT subtotal FROM detalle_factura WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $detalle = $stmt->fetch();
    
    // Eliminar detalle
    $stmt = $pdo->prepare("DELETE FROM detalle_factura WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    // Actualizar total de la factura
    $stmt = $pdo->prepare("
        UPDATE factura 
        SET total = COALESCE((SELECT SUM(subtotal) FROM detalle_factura WHERE factura_id = :factura_id), 0)
        WHERE id = :factura_id
    ");
    $stmt->execute([':factura_id' => $factura_id]);
    
    header("Location: ../factura/view.php?id=" . $factura_id);
    exit;
} catch (PDOException $e) {
    die("Error al eliminar detalle: " . $e->getMessage());
}
?>
