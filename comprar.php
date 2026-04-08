<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
include 'db.php';
session_start();

if(!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

if(isset($_POST['id_libro'])) {

    $id_usuario = $_SESSION['id_usuario'];
    $id_libro   = $_POST['id_libro'];

    // Verificar stock y obtener precio
    $stmt = $conn->prepare("SELECT * FROM libros WHERE id_libro = ?");
    $stmt->bind_param("i", $id_libro);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $libro = $resultado->fetch_assoc();
    $stmt->close();

    if($libro && $libro['stock'] > 0) {

        $total = $libro['precio'];

        // 1. Insertar compra
        $stmtCompra = $conn->prepare("INSERT INTO compras (id_usuario, total) VALUES (?, ?)");
        $stmtCompra->bind_param("id", $id_usuario, $total);
        $stmtCompra->execute();
        $id_compra = $conn->insert_id;
        $stmtCompra->close();

        // 2. Insertar detalle
        $stmtDetalle = $conn->prepare("INSERT INTO detalle_compras (id_compra, id_libro, cantidad, precio_unitario) VALUES (?, ?, 1, ?)");
        $stmtDetalle->bind_param("iid", $id_compra, $id_libro, $total);
        $stmtDetalle->execute();
        $stmtDetalle->close();

        // 3. Insertar factura
        $stmtFactura = $conn->prepare("INSERT INTO facturas (id_compra, id_usuario, total) VALUES (?, ?, ?)");
        $stmtFactura->bind_param("iid", $id_compra, $id_usuario, $total);
        $stmtFactura->execute();
        $id_factura = $conn->insert_id;
        $stmtFactura->close();

        // 4. Restar stock
        $stmtStock = $conn->prepare("UPDATE libros SET stock = stock - 1 WHERE id_libro = ?");
        $stmtStock->bind_param("i", $id_libro);
        $stmtStock->execute();
        $stmtStock->close();

        // Redirigir a la factura
        echo "<script>
                window.location.href='factura.php?id_factura=$id_factura';
              </script>";

    } else {
        echo "<script>
                alert('Lo sentimos, no hay stock disponible.');
                window.location.href='catalogo.php';
              </script>";
    }

} else {
    header("Location: catalogo.php");
    exit();
}
?>
</body>
</html>