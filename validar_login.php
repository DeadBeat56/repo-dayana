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

        $correo = $_POST['correo'];
        $password = $_POST['password'];

        // Consultamos tu base de datos biblioteca_virtual
        $sql = "SELECT * FROM usuarios WHERE correo = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $correo, $password);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($user = $resultado->fetch_assoc()) {
            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['nombre'] = $user['nombre'];
            header("Location: catalogo.php"); // Si es correcto, va al catálogo
        } else {
            echo "<script>alert('Error: Datos incorrectos'); window.location.href='login.html';</script>";
        }
    ?>
</body>
</html>