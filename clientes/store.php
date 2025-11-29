<?php
include "../config/conexion.php";

if (empty($_POST['nombre']) || empty($_POST['email'])) {
    die("Error: Nombre y email son obligatorios.");
}

try {
    $sql = "INSERT INTO clientes (nombre, email, telefono, direccion) VALUES (:nombre, :email, :telefono, :direccion)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => htmlspecialchars($_POST['nombre']),
        ':email' => htmlspecialchars($_POST['email']),
        ':telefono' => htmlspecialchars($_POST['telefono'] ?? ''),
        ':direccion' => htmlspecialchars($_POST['direccion'] ?? '')
    ]);
    
    header("Location: list.php?msg=success");
    exit;
} catch (PDOException $e) {
    die("Error al guardar cliente: " . $e->getMessage());
}
?>
