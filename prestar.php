<?php
include 'db.php';
session_start();

// Verificamos que el usuario esté logueado y que venga un ID de libro
if (isset($_POST['id_libro']) && isset($_SESSION['id_usuario'])) {
    
    $id_user = $_SESSION['id_usuario'];
    $id_libro = $_POST['id_libro'];
    $fecha = date('Y-m-d');

    // Usamos prepared statements para evitar SQL injection
    $stmtStock = $conn->prepare("SELECT stock FROM libros WHERE id_libro = ?");
    $stmtStock->bind_param("i", $id_libro);
    $stmtStock->execute();
    $resStock = $stmtStock->get_result();
    $libro = $resStock->fetch_assoc();
    $stmtStock->close();

    if ($libro && $libro['stock'] > 0) {
        
        // Insertar el registro del préstamo
        $stmtInsert = $conn->prepare("INSERT INTO prestamos (id_usuario, id_libro, fecha_prestamo) VALUES (?, ?, ?)");
        $stmtInsert->bind_param("iis", $id_user, $id_libro, $fecha);

        if ($stmtInsert->execute()) {
            $stmtInsert->close();

            // Restar 1 al stock
            $stmtUpdate = $conn->prepare("UPDATE libros SET stock = stock - 1 WHERE id_libro = ?");
            $stmtUpdate->bind_param("i", $id_libro);
            $stmtUpdate->execute();
            $stmtUpdate->close();

            echo "<script>
                    alert('¡Préstamo registrado correctamente!');
                    window.location.href='catalogo.php';
                  </script>";
        } else {
            $stmtInsert->close();
            echo "<script>
                    alert('Error al procesar el préstamo.');
                    window.location.href='catalogo.php';
                  </script>";
        }

    } else {
        // Si el stock es 0 o el libro no existe
        echo "<script>
                alert('Lo sentimos, no hay stock disponible de este libro.');
                window.location.href='catalogo.php';
              </script>";
    }

} else {
    // Si se intenta entrar directamente sin enviar datos
    header("Location: catalogo.php");
    exit();
}
?>