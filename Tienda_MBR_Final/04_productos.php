<?php

// Verificamos si se envió el formulario por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapamos los datos para seguridad básica
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    // Consulta SQL para insertar el registro
    $sql = "INSERT INTO PRODUCTO (nombre, descripcion, precio, stock)
            VALUES ('$nombre', '$descripcion', '$precio', '$stock')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('¡Producto registrado exitosamente!');
        window.location.href = '01_prod_registro.php';
        </script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conexion) . "');
        window.location.href = '01_prod_registro.php';
        </script>";
    }
}
?>
