<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Clientes - Empresa de Tecnología Master Boot Record</title>
    <link rel="stylesheet" href="03_estilo_MBR.css">

    <?php
    // 1. Se inicia PHP y los archivos
    include '04_conexion_bd.php';
    include '04_registro_clientes.php';
    ?>
</head>

<body>
    <div class="layout" style="display: flex;">
    <main class="contenedor-servicios">
        <header>
        <!-- Encabezado -->
            <h1>Empresa de Tecnología Master Boot Record</h1>
            <!-- Barra de navegación -->
            <nav>
                <a href="01_ Tienda_MBR.html" target="_self"><strong>Catálgo Principal</strong></a>
                <a href="Ofertas.html" target="_self"><strong>Ofertas Semanales</strong></a>
                <a href="Servicio Cliente.html" target="_self"><strong>Servicio al Cliente</strong></a>
            </nav>
        </header>

        //? Registro de los Clientes
        <h2 class="titulo-seccion">Registro de <span>Clientes</span></h2>
        <section id="registro-clientes">
            <article class="servicio-card">
                <form action="01_clientes_registro.php" method="POST" onsubmit="return validar_cliente(event)">
                    <label for="nombre">Nombre Completo:</label> <br>
                    <input type="text" id="nombre" name="nombre">
                    <br><br>

                    <label for="email">Correo Electrónico:</label><br>
                    <input type="email" id="email" name="email">
                    <br><br>

                    <label for="direccion">Dirección de Despacho:</label><br>
                    <input type="text" id="direccion" name="direccion">

                    <br><br>
                    <input type="submit" value="Registrar Cliente" class="btn-submit">
                    </form>
            </article>
        </section>

        <footer>
        <p>&copy; 2025 Empresa de Tecnología Master Boot Record. Todos los derechos reservados.</p>
        </footer>
    </main>
    </dive>

    //?Barra lateral
    <aside class="contenedor-servicios" style="margin-left: 20px; max-width: 300px;">
        //? Buscado
            <h2 class="titulo-seccion">Buscar</h2>
            <!--? Boton de buscador -->
            <input type="search" placeholder="Buscar Catálogo" id="buscador">
            <!--? Resultados de búsqueda para laptops -->
            <div id="busqueda-laptops"></div>

        //? Gestioón de Clientes y Productos
        <h2 class="titulo-seccion"><span>Gestion de <br><strong>Clientes</strong> & <strong>Productos</strong></span></h2>
        <ul>
                <li><a href="01_prod_registros.php">Registrar Producto</a></li>
        </ul>

        <!--Contacto-->
        <h2 class="titulo-seccion">Contacto</h2>
            <p style="font-size: 0.9rem;">
                <strong>Dirección:</strong> Av. Playa Ancha 860, Valparaíso.
                <strong>Horario:</strong> Lunes a Viernes 9:00 - 18:00.
                <strong>Teléfono:</strong> +56 320987564 <br>
                <strong>Email:</strong> contacto@masterbootrecord.cl
            </p>
    </aside>

    //? Script para funcionalidad de búsqueda -->
    <script src="03_Tienda_MBR.js"></script>

    //? Script para validar los datos -->
    <script src="validar_cliente.js"></script>
</body>
</html>