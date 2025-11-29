<?php
include "../config/conexion.php";

if (empty($_POST['factura_id']) || empty($_POST['producto_id']) || empty($_POST['cantidad'])) {
    die("Error: Datos incompletos.");
}

try {
    $factura_id = $_POST['factura_id'];
    $producto_id = $_POST['producto_id'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $subtotal = $cantidad * $precio;
    
    // Insertar detalle
    $sql = "INSERT INTO detalle_factura (factura_id, producto_id, cantidad, precio, subtotal) 
            VALUES (:factura_id, :producto_id, :cantidad, :precio, :subtotal)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':factura_id' => $factura_id,
        ':producto_id' => $producto_id,
        ':cantidad' => $cantidad,
        ':precio' => $precio,
        ':subtotal' => $subtotal
    ]);
    
    // Actualizar total de la factura
    $stmt = $pdo->prepare("
        UPDATE factura 
        SET total = (SELECT SUM(subtotal) FROM detalle_factura WHERE factura_id = :factura_id)
        WHERE id = :factura_id
    ");
    $stmt->execute([':factura_id' => $factura_id]);
    
    header("Location: ../factura/view.php?id=" . $factura_id);
    exit;
} catch (PDOException $e) {
    die("Error al agregar detalle: " . $e->getMessage());
}
?>
