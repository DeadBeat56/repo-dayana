<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Procesar devolución si se presionó el botón
if(isset($_POST['devolver']) && isset($_POST['id_prestamo'])) {
    $id_prestamo = $_POST['id_prestamo'];
    $fecha_devolucion = date('Y-m-d');

    $stmt = $conn->prepare("
        UPDATE prestamos 
        SET estado = 'devuelto', fecha_devolucion = ?
        WHERE id_prestamo = ? AND id_usuario = ?
    ");
    $stmt->bind_param("sii", $fecha_devolucion, $id_prestamo, $id_usuario);

    if($stmt->execute()) {
        // Regresar 1 al stock del libro
        $stmtStock = $conn->prepare("
            UPDATE libros l
            JOIN prestamos p ON l.id_libro = p.id_libro
            SET l.stock = l.stock + 1
            WHERE p.id_prestamo = ?
        ");
        $stmtStock->bind_param("i", $id_prestamo);
        $stmtStock->execute();
        $stmtStock->close();
    }
    $stmt->close();
}

// Traer préstamos del usuario con info del libro
$stmt = $conn->prepare("
    SELECT p.id_prestamo, l.titulo, l.autor, p.fecha_prestamo, 
           p.fecha_devolucion, p.estado
    FROM prestamos p
    JOIN libros l ON p.id_libro = l.id_libro
    WHERE p.id_usuario = ?
    ORDER BY p.fecha_prestamo DESC
");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Préstamos | EduLibrary</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .historial-container {
            max-width: 950px;
            margin: 40px auto;
            padding: 20px;
        }
        .historial-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 24px;
            color: #fff;
        }
        .tabla-prestamos {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            overflow: hidden;
        }
        .tabla-prestamos th {
            background: rgba(255,255,255,0.1);
            padding: 14px 16px;
            text-align: left;
            font-weight: 700;
            color: #fff;
        }
        .tabla-prestamos td {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            color: rgba(255,255,255,0.85);
        }
        .tabla-prestamos tr:last-child td {
            border-bottom: none;
        }
        .badge-activo {
            background: #22c55e;
            color: #fff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .badge-devuelto {
            background: #6b7280;
            color: #fff;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .btn-devolver {
            background: #ef4444;
            color: #fff;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-devolver:hover {
            background: #dc2626;
        }
        .sin-prestamos {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255,255,255,0.5);
            font-size: 1.1rem;
        }
        .btn-volver {
            display: inline-block;
            margin-top: 24px;
            padding: 10px 24px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-volver:hover {
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body class="main-bg">

    <div class="historial-container">
        <h1 class="historial-title">Mis Préstamos</h1>

        <?php if($resultado->num_rows > 0): ?>
            <table class="tabla-prestamos">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Libro</th>
                        <th>Autor</th>
                        <th>Fecha Préstamo</th>
                        <th>Fecha Devolución</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id_prestamo']; ?></td>
                            <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($row['autor']); ?></td>
                            <td><?php echo $row['fecha_prestamo']; ?></td>
                            <td><?php echo $row['fecha_devolucion'] ?? '—'; ?></td>
                            <td>
                                <?php if($row['estado'] == 'activo'): ?>
                                    <span class="badge-activo">Activo</span>
                                <?php else: ?>
                                    <span class="badge-devuelto">Devuelto</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['estado'] == 'activo'): ?>
                                    <!-- Botón para marcar como devuelto -->
                                    <form action="historial.php" method="POST">
                                        <input type="hidden" name="id_prestamo" value="<?php echo $row['id_prestamo']; ?>">
                                        <button type="submit" name="devolver" value="1" class="btn-devolver"
                                            onclick="return confirm('¿Confirmas la devolución de este libro?')">
                                            Devolver
                                        </button>
                                    </form>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="sin-prestamos">
                No tienes préstamos registrados aún.
            </div>
        <?php endif; ?>

        <a href="catalogo.php" class="btn-volver">← Volver al Catálogo</a>
    </div>

</body>
</html>