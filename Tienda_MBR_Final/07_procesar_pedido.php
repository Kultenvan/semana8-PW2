<?php
include '04_conexion_bd.php';

// Se registra un nuevo pedido en la tabla COMPRA
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cliente = $_POST['id_cliente'];
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];

    // Consulta SQL para insertar el registro
    $sql = "INSERT INTO COMPRA (id_cliente, id_producto, cantidad, fecha)
            VALUES ('$id_cliente', '$id_producto', '$cantidad', NOW())";

    if (mysqli_query($conexion, $sql)) {
        echo "Pedido procesado exitosamente.";
    } else {
        echo "Error al procesar el pedido: " . mysqli_error($conexion);
    }
}
?>