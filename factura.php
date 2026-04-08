<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_factura = isset($_GET['id_factura']) ? $_GET['id_factura'] : 0;

// Traer datos de la factura
$stmt = $conn->prepare("
    SELECT f.id_factura, f.fecha_emision, f.total,
           u.nombre, u.correo,
           l.titulo, l.autor, l.precio,
           dc.cantidad
    FROM facturas f
    JOIN usuarios u ON f.id_usuario = u.id_usuario
    JOIN compras c ON f.id_compra = c.id_compra
    JOIN detalle_compras dc ON dc.id_compra = c.id_compra
    JOIN libros l ON dc.id_libro = l.id_libro
    WHERE f.id_factura = ? AND f.id_usuario = ?
");
$stmt->bind_param("ii", $id_factura, $_SESSION['id_usuario']);
$stmt->execute();
$resultado = $stmt->get_result();
$datos = $resultado->fetch_assoc();
$stmt->close();

if(!$datos) {
    header("Location: catalogo.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #<?php echo $id_factura; ?> | EduLibrary</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .factura-wrapper {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
        }

        .factura-box {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
        }

        .factura-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .factura-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
        }

        .factura-logo span {
            display: block;
            font-size: 0.85rem;
            font-weight: 400;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        .factura-num {
            text-align: right;
        }

        .factura-num h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #7c3aed;
        }

        .factura-num p {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        .factura-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .factura-info h4 {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.4);
            margin-bottom: 8px;
        }

        .factura-info p {
            font-size: 0.95rem;
            color: #fff;
            line-height: 1.6;
        }

        .factura-tabla {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .factura-tabla th {
            background: rgba(255,255,255,0.08);
            padding: 12px 16px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.5);
        }

        .factura-tabla td {
            padding: 16px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            color: #fff;
            font-size: 0.95rem;
        }

        .factura-total {
            display: flex;
            justify-content: flex-end;
            gap: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 40px;
        }

        .factura-total .label {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.5);
        }

        .factura-total .valor {
            font-size: 1.5rem;
            font-weight: 700;
            color: #10b981;
        }

        .factura-footer {
            text-align: center;
            color: rgba(255,255,255,0.3);
            font-size: 0.8rem;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .factura-acciones {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-imprimir {
            padding: 12px 30px;
            background: #7c3aed;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-imprimir:hover { opacity: 0.85; }

        @media print {
            .factura-acciones { display: none; }
            .footer-controls { display: none; }
            body { background: white; color: black; }
            .factura-box { border: 1px solid #ccc; }
        }
    </style>
</head>
<body class="main-bg">

    <div class="factura-wrapper">
        <div class="factura-box">

            <!-- Encabezado -->
            <div class="factura-header">
                <div class="factura-logo">
                    EduLibrary
                    <span>Tu biblioteca digital</span>
                </div>
                <div class="factura-num">
                    <h2>FACTURA #<?php echo str_pad($id_factura, 4, '0', STR_PAD_LEFT); ?></h2>
                    <p><?php echo date('d/m/Y H:i', strtotime($datos['fecha_emision'])); ?></p>
                </div>
            </div>

            <!-- Info cliente -->
            <div class="factura-info">
                <div>
                    <h4>Facturado a</h4>
                    <p>
                        <?php echo htmlspecialchars($datos['nombre']); ?><br>
                        <?php echo htmlspecialchars($datos['correo']); ?>
                    </p>
                </div>
                <div>
                    <h4>Estado</h4>
                    <p style="color: #10b981; font-weight: 700;">✅ Pagado</p>
                </div>
            </div>

            <!-- Detalle -->
            <table class="factura-tabla">
                <thead>
                    <tr>
                        <th>Libro</th>
                        <th>Autor</th>
                        <th>Cant.</th>
                        <th>Precio</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo htmlspecialchars($datos['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($datos['autor']); ?></td>
                        <td><?php echo $datos['cantidad']; ?></td>
                        <td>$<?php echo number_format($datos['precio'], 2); ?></td>
                    </tr>
                </tbody>
            </table>

            <!-- Total -->
            <div class="factura-total">
                <span class="label">TOTAL</span>
                <span class="valor">$<?php echo number_format($datos['total'], 2); ?></span>
            </div>

            <!-- Pie -->
            <div class="factura-footer">
                Gracias por tu compra en EduLibrary · Este documento es tu comprobante de pago
            </div>

        </div>

        <!-- Botones -->
        <div class="factura-acciones">
            <button class="btn-imprimir" onclick="window.print()">Imprimir Factura</button>
            <a href="catalogo.php" class="btn-ui btn-green" style="width:auto; padding: 12px 30px;">
                Volver al Catálogo
            </a>
            <a href="mis_compras.php" class="btn-ui btn-purple" style="width:auto; padding: 12px 30px;">
                Mis Compras
            </a>
        </div>
    </div>

</body>
</html>