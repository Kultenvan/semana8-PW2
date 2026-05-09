<?php

// 🛠️ Configuración de conexion a la base de datos
$host = "localhost";
$user = "root";      // Usuario por defecto
$pass = "";          // Contraseña por defecto vacía
$db   = "TIENDA_MBR"; // Nombre de la base de datos creada en PHPMyAdmin

// Crear conexión usando el método MySQLi
$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error()) . "<br>";
}

// Establecer el juego de caracteres a utf8 para evitar problemas con tildes
mysqli_set_charset($conexion, "utf8");
?>

