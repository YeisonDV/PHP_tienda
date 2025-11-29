<?php
include "../config/conexion.php";

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = :id");
    $stmt->execute(['id' => $id]);
    
    header("Location: list.php?msg=deleted");
    exit;
} catch (PDOException $e) {
    die("Error al eliminar categoría: " . $e->getMessage());
}
?>
