<?php
$productos = [
    ["nombre" => "teclado", "precio" => 50000],
    ["nombre" => "mouse", "precio" => 30000],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <tittle>Productos</tittle>
</head>
<body>
<h1>Lista de Productos</h1>

<?php foreach($productos as $p): ?>
  <div>
    <h3><?php echo $p["nombre"]; ?></h3>
    <p>Precio: <?php echo $p["Precio"]; ?></p>
  </div>

<?php endforeach; ?>

</body>
</html>