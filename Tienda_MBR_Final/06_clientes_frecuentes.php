<?php
include '04_conexion_bd.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes Frecuentes - Master Boot Record</title>
    <link rel="stylesheet" href="02_estilo_MBR.css">
    <style>
        .tabla-avanzada { width: 100%; border-collapse: collapse; background: #1e293b; color: #f8fafc; }
        .tabla-avanzada th, .tabla-avanzada td { padding: 15px; border: 1px solid #334155; text-align: center; }
        .tabla-avanzada th { background-color: #f472b6; color: white; } /* Color distintivo para consulta avanzada */
        .destacado { color: #38bdf8; font-weight: bold; font-size: 1.1rem; }
    </style>
</head>
<body>
    <main class="contenedor-servicios">
        <h1>Análisis de Ventas Avanzado</h1>
        <h2 class="titulo-seccion">Clientes con más de <span>2 Compras</span></h2>

        <table class="tabla-avanzada">
            <thead>
                <tr>
                    <th>Nombre del Cliente</th>
                    <th>Email de Contacto</th>
                    <th>Total de Compras Realizadas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // CONSULTA AVANZADA SQL
                $sql = "SELECT c.nombre, c.email, COUNT(co.id_compra) AS total_compras
                        FROM CLIENTE c
                        INNER JOIN COMPRA co ON c.id_cliente = co.id_cliente
                        GROUP BY c.id_cliente
                        HAVING total_compras > 2
                        ORDER BY total_compras DESC";

                $resultado = mysqli_query($conexion, $sql);

                if (mysqli_num_rows($resultado) > 0) {
                    while($fila = mysqli_fetch_assoc($resultado)) {
                        echo "<tr>
                                <td>{$fila['nombre']}</td>
                                <td>{$fila['email']}</td>
                                <td class='destacado'>{$fila['total_compras']} compras</td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No hay clientes con más de 2 compras aún.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: center;">
            <a href="05_ver_registros.php" class="btn-submit" style="text-decoration:none; padding: 10px;">Volver al Panel General</a>
        </div>
    </main>
</body>
</html>