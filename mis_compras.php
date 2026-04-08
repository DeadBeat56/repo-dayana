<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

$stmt = $conn->prepare("
    SELECT f.id_factura, f.fecha_emision, f.total,
           l.titulo, l.autor, dc.cantidad
    FROM facturas f
    JOIN compras c ON f.id_compra = c.id_compra
    JOIN detalle_compras dc ON dc.id_compra = c.id_compra
    JOIN libros l ON dc.id_libro = l.id_libro
    WHERE f.id_usuario = ?
    ORDER BY f.fecha_emision DESC
");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Compras | EduLibrary</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="main-bg">

    <div class="historial-container">
        <h1 class="historial-title">Mis Compras</h1>

        <?php if($resultado->num_rows > 0): ?>
            <table class="tabla-prestamos">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Libro</th>
                        <th>Autor</th>
                        <th>Cantidad</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo str_pad($row['id_factura'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($row['autor']); ?></td>
                            <td><?php echo $row['cantidad']; ?></td>
                            <td>$<?php echo number_format($row['total'], 2); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_emision'])); ?></td>
                            <td>
                                <a href="factura.php?id_factura=<?php echo $row['id_factura']; ?>" 
                                   class="badge-activo" style="text-decoration:none; padding: 6px 14px;">
                                    Ver Factura
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="sin-prestamos">
                No tienes compras registradas aún.
            </div>
        <?php endif; ?>

        <a href="catalogo.php" class="btn-volver">← Volver al Catálogo</a>
    </div>

    <footer class="footer-controls">
        <a href="historial.php" class="btn-ui btn-purple">Mis Préstamos</a>
        <a href="mis_compras.php" class="btn-ui btn-green">Mis Compras</a>
        <a href="index.html" class="btn-ui btn-red-outline">Cerrar Sesión</a>
    </footer>

</body>
</html>