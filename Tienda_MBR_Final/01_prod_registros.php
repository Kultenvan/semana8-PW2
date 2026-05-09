<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Productos - Master Boot Record</title>
    <link rel="stylesheet" href="03_estilo_MBR.css">
    <?php
    // 1. Se inicia PHP y los archivos
    include '04_conexion_bd.php';
    include '04_productos.php';
    ?>
</head>

<body>
    <div class="layout" style="display: flex;">
        <main class="contenedor-servicios">
            <header>
                <h1>Empresa de Tecnología Master Boot Record</h1>
                <nav>
                    <a href="01_Tienda_MBR.php"><strong>Catálogo Principal</strong></a>
                    <a href="Ofertas.html"><strong>Ofertas Semanales</strong></a>
                    <a href="Servicio-cliente.html"><strong>Servicio al Cliente</strong></a>
                </nav>
            </header>
            //? Registro de los Productos
            <h2 class="titulo-seccion">Registro de <span>Productos</span></h2>
            <section id="registro-productos">
                <article class="servicio-card">

                    <form action="01_prod_registros.php" method="POST" onsubmit="return validar_producto(event)">

                        <label for="nombre">Nombre del Producto:</label> <br><br>
                        <input type="text" id="nombre" name="nombre"> <br><br>

                        <label for="precio">Precio ($):</label> <br><br>
                        <input type="number" id="precio" name="precio" step="0.01"> <br><br>

                        <label for="stock">Stock (Unidades):</label> <br><br>
                        <input type="number" id="stock" name="stock"> <br><br>

                        <label for="descripcion">Descripción:</label> <br><br>
                        <textarea id="descripcion" name="descripcion" rows="4"></textarea> <br><br>

                        <br><br>
                        <input type="submit" value="Registrar Producto" class="btn-submit">
                    </form>

                </article>
            </section>

            <footer>
                <p>&copy; 2026 Empresa de Tecnología Master Boot Record. Todos los derechos reservados.</p>
            </footer>
        </main>

        <aside class="sidebar">
            <h2 class="titulo-seccion">Buscar</h2>
            <input type="search" placeholder="Buscar Catálogo" id="buscador">

            <h2 class="titulo-seccion"><span>Gestión de <br><strong>Clientes</strong> & <strong>Productos</strong></span></h2>
            <ul>
                <li><a href="01_clientes_registro.php">Registrar Cliente</a></li>
            </ul>

            <h2 class="titulo-seccion">Contacto</h2>
            <p style="font-size: 0.9rem;">
                <strong>Dirección:</strong> Av. Playa Ancha 860, Valparaíso.<br>
                <strong>Teléfono:</strong> +56 320987564 <br>
                <strong>Email:</strong> contacto@masterbootrecord.cl
            </p>
        </aside>
    </div>

    <script src="validar_producto.js"></script>
</body>
</html>