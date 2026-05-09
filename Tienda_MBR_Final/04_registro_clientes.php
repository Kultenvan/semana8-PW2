<?php

//* Recibe los datos enviados desde formulario  una vez que hayan sido validados
//* por el archivo de JavaScript para insentarlos en la base de datos.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);

    $sql = "INSERT INTO CLIENTE (nombre, email, direccion)
            VALUES ('$nombre', '$email', '$direccion')";

    if (mysqli_query($conexion, $sql)) {
        // Se crear una alerta emergente indicando el registro del cliente
        echo "<script>alert('¡Cliente registrado exitosamente!');
        window.location.href = '01_clientes_registro.php';
        </script>";
    } else {
    // Se hace lo mismo para el error
        echo "<script>alert('Error: " . mysqli_error($conexion) . "');
        window.location.href = '01_clientes_registro.php';
        </script>";
    }
}