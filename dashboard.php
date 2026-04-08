<?php
include 'db.php';
// Consultamos los libros
$sql = "SELECT * FROM libros";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Mi Biblioteca Virtual</title>
</head>
<body class="libros-bg">
    <div class="container">
        <h1>Catálogo de Libros</h1>
        <div class="grid-libros">
            <?php while($libro = $resultado->fetch_assoc()): ?>
                <div class="card-libro">
                    <h3><?php echo $libro['titulo']; ?></h3>
                    <p>Autor: <b><?php echo $libro['autor']; ?></b></p>
                    <p class="precio">$<?php echo $libro['precio']; ?></p>
                    <p>Stock: <?php echo $libro['stock']; ?></p>
                    <button class="btn-prestamo">Solicitar Préstamo</button>
                    <button class="btn-venta">Comprar</button>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>