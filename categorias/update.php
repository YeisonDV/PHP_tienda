<?php
include "../config/conexion.php";

if (empty($_POST['id']) || empty($_POST['nombre'])) {
    die("Error: Datos incompletos.");
}

try {
    $sql = "UPDATE categorias SET nombre = :nombre WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => htmlspecialchars($_POST['nombre']),
        ':id' => $_POST['id']
    ]);
    
    header("Location: list.php?msg=updated");
    exit;
} catch (PDOException $e) {
    die("Error al actualizar categoría: " . $e->getMessage());
}
?>
