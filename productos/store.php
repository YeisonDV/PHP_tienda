<?php
include "../config/conexion.php";

if (empty($_POST['nombre']) || empty($_POST['precio'])) {
    die("Error: Debes completar todos los campos.");
}

try {
    $sql = "INSERT INTO productos (nombre, precio) VALUES (:n, :p)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'n' => htmlspecialchars($_POST['nombre']),
        'p' => $_POST['precio']
    ]);
    
    header("Location: list.php?msg=success");
    exit;
} catch (PDOException $e) {
    die("Error al guardar producto: " . $e->getMessage());
}
?>
