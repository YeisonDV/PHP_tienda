<?php
include "../config/conexion.php";

if (empty($_POST['id']) || empty($_POST['nombre']) || empty($_POST['email'])) {
    die("Error: Datos incompletos.");
}

try {
    $sql = "UPDATE clientes SET nombre = :nombre, email = :email, telefono = :telefono, direccion = :direccion WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => htmlspecialchars($_POST['nombre']),
        ':email' => htmlspecialchars($_POST['email']),
        ':telefono' => htmlspecialchars($_POST['telefono'] ?? ''),
        ':direccion' => htmlspecialchars($_POST['direccion'] ?? ''),
        ':id' => $_POST['id']
    ]);
    
    header("Location: list.php?msg=updated");
    exit;
} catch (PDOException $e) {
    die("Error al actualizar cliente: " . $e->getMessage());
}
?>
