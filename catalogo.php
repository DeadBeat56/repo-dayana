<?php
session_start();
include 'db.php'; 

if(!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
    exit();
}

$generosQuery = $conn->query("
    SELECT genero, COUNT(*) as total, MIN(precio) as precio_desde 
    FROM libros 
    GROUP BY genero 
    ORDER BY genero
");

$iconos = [
    'Terror'          => '👻',
    'Romance'         => '💕',
    'Fantasía'        => '🧙',
    'Literatura'      => '📖',
    'Historia'        => '🏛️',
    'Aventura'        => '⚔️',
    'Ciencia Ficción' => '🚀'
];

$colores = [
    'Terror'          => 'linear-gradient(135deg, #7f1d1d, #991b1b)',
    'Romance'         => 'linear-gradient(135deg, #831843, #9d174d)',
    'Fantasía'        => 'linear-gradient(135deg, #1e3a5f, #1e40af)',
    'Literatura'      => 'linear-gradient(135deg, #14532d, #166534)',
    'Historia'        => 'linear-gradient(135deg, #78350f, #92400e)',
    'Aventura'        => 'linear-gradient(135deg, #164e63, #155e75)',
    'Ciencia Ficción' => 'linear-gradient(135deg, #312e81, #3730a3)'
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo | EduLibrary</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="main-bg">

    <div class="layout-container">

        <!-- HEADER LATERAL -->
        <header class="header-side">
            <h1 class="logo-text">EduLibrary</h1>
            <p class="welcome-text">Bienvenido, <b><?php echo htmlspecialchars($_SESSION['nombre']); ?></b></p>
        </header>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="main-content">

            <!-- TÍTULO (rojo en el dibujo) -->
            <h1 class="catalogo-titulo">EduLibrary</h1>

            <!-- SUBTÍTULO (fucsia en el dibujo) -->
            <h2 class="catalogo-subtitulo">Explora por Género</h2>

            <!-- TARJETAS (verde en el dibujo) -->
            <div class="generos-grid">
                <?php while($g = $generosQuery->fetch_assoc()):
                    $icono = $iconos[$g['genero']]  ?? '📚';
                    $fondo = $colores[$g['genero']] ?? 'linear-gradient(135deg, #1f2937, #374151)';
                ?>
                    <a href="libros.php?genero=<?php echo urlencode($g['genero']); ?>" 
                       class="genero-card"
                       style="background: <?php echo $fondo; ?>;">
                        <div class="genero-icono"><?php echo $icono; ?></div>
                        <div class="genero-nombre"><?php echo htmlspecialchars($g['genero']); ?></div>
                        <div class="genero-info">
                            <?php echo $g['total']; ?> libros · desde $<?php echo number_format($g['precio_desde'], 2); ?>
                        </div>
                    </a>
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