<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$genero = isset($_GET['genero']) ? $_GET['genero'] : '';

if(empty($genero)) {
    header("Location: catalogo.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM libros WHERE genero = ? ORDER BY titulo");
$stmt->bind_param("s", $genero);
$stmt->execute();
$resultado = $stmt->get_result();

$iconos = [
    'Terror'          => '👻',
    'Romance'         => '💕',
    'Fantasía'        => '🧙',
    'Literatura'      => '📖',
    'Historia'        => '🏛️',
    'Aventura'        => '⚔️',
    'Ciencia Ficción' => '🚀'
];
$icono = $iconos[$genero] ?? '📚';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($genero); ?> | EduLibrary</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="main-bg">

    <div class="layout-container">
        <header class="header-side">
            <h1 class="logo-text">EduLibrary</h1>
            <p class="welcome-text">Bienvenido, <b><?php echo htmlspecialchars($_SESSION['nombre']); ?></b></p>
            <a href="catalogo.php" class="btn-volver-side">← Géneros</a>
        </header>

        <main class="main-content">
            <h2 class="section-title"><?php echo $icono . ' ' . htmlspecialchars($genero); ?></h2>

            <div class="cards-row">
                <?php while($libro = $resultado->fetch_assoc()): ?>
                    <div class="glass-card">
                        <div class="status-label">
                            <?php echo $libro['stock'] > 0 ? 'Disponible' : 'Sin stock'; ?>
                        </div>

                        <h3 class="book-title"><?php echo htmlspecialchars($libro['titulo']); ?></h3>
                        <p class="book-author"><?php echo htmlspecialchars($libro['autor']); ?></p>

                        <div class="card-footer">
                            <b class="price">$<?php echo number_format($libro['precio'], 2); ?></b>
                            <span class="stock">| Stock: <?php echo $libro['stock']; ?></span>
                        </div>

                        <form action="prestar.php" method="POST">
                            <input type="hidden" name="id_libro" value="<?php echo $libro['id_libro']; ?>">
                            <button type="submit" class="btn-ui btn-purple"
                                <?php echo $libro['stock'] == 0 ? 'disabled' : ''; ?>>
                                Solicitar Préstamo
                            </button>
                        </form>

                        <form action="comprar.php" method="POST">
                            <input type="hidden" name="id_libro" value="<?php echo $libro['id_libro']; ?>">
                            <button type="submit" class="btn-ui btn-green"
                                <?php echo $libro['stock'] == 0 ? 'disabled' : ''; ?>>
                                Comprar
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>

    <footer class="footer-controls">
        <a href="historial.php" class="btn-ui btn-purple">Mis Préstamos</a>
        <a href="mis_compras.php" class="btn-ui btn-green">Mis Compras</a>
        <a href="index.html" class="btn-ui btn-red-outline">Cerrar Sesión</a>
    </footer>

</body>
</html>