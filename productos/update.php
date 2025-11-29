<?php
include "../config/conexion.php";

if (empty($_POST['id']) || empty($_POST['nombre']) || empty($_POST['precio'])) {
    die("Error: Datos incompletos.");
}

try {
    $sql = "UPDATE productos SET nombre=:n, precio=:p WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'n' => htmlspecialchars($_POST['nombre']),
        'p' => $_POST['precio'],
        'id' => $_POST['id']
    ]);
    
    header("Location: list.php?msg=updated");
    exit;
} catch (PDOException $e) {
    die("Error al actualizar producto: " . $e->getMessage());
}
?>