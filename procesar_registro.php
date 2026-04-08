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

        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $password = $_POST['password'];

        // 1. Validamos que el correo no exista ya en la tabla usuarios
        $check = $conn->query("SELECT id_usuario FROM usuarios WHERE correo = '$correo'");

        if ($check->num_rows > 0) {
            echo "<script>alert('Este correo ya está registrado'); window.history.back();</script>";
        } else {
            // 2. Insertamos si es nuevo
            $sql = "INSERT INTO usuarios (nombre, correo, password) VALUES ('$nombre', '$correo', '$password')";
            if ($conn->query($sql)) {
                echo "<script>alert('¡Registro exitoso! Ya puedes entrar'); window.location.href='login.html';</script>";
            }
        }
    ?>
</body>
</html>