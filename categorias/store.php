<?php
include "../config/conexion.php";

if (empty($_POST['nombre'])) {
    die("Error: El nombre de la categoría es obligatorio.");
}

try {
    $sql = "INSERT INTO categorias (nombre) VALUES (:nombre)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nombre' => htmlspecialchars($_POST['nombre'])]);
    
    header("Location: list.php?msg=success");
    exit;
} catch (PDOException $e) {
    die("Error al guardar categoría: " . $e->getMessage());
}
?>
