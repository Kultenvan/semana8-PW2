//* Ejercicio Semana 3: DOM-Objetos-Eventos

// *Puente hacia la página HTML por medio del ID
const busqueda_catalogo = document.getElementById("buscador");

// *Puente hacia el contenedor de resultados de laptops por medio del ID
const busqueda_laptops = document.getElementById("busqueda-laptops");

//? Creación de un carrito de compras
// Array para almacenar los productos agregados
let carrito_compras = [];

//* Función para agregar un producto al carrito
function agregar_carrito(laptop)
{
    carrito_compras.push(laptop);
    alert(` El producto ${laptop.marca} ha sido agregado al carrito`);

    // Notificación de envío gratis por compras sobre $500.000
    if (laptop.precio >= 500000)
    {
        alert("¡Felicidades! Tu envío es gratis por compras sobre $500.000");
    }
    else
    {
        alert("Recuerda por compras sobre $500.000 el envío es gratis");
    }

    // Descuentro 15% por comprar sobre $700.000
    if (laptop.precio >= 700000)
    {
        let descuento = laptop.precio * 0.15;
        let precio_con_descuento = laptop.precio - descuento;
        alert(`¡Felicidades! Has obtenido un descuento del 15%. El precio con descuento es: $${precio_con_descuento}`);
    }
}

//? Catálogo de la Empresa de Tecnología Master Boot Record
// Objetos: Catálogo de productos: Laptops
const catalogo_laptops = [
    {
        marca: "ASUS TUF Gaming A15",
        categoria: "Gama Baja",
        precio: 400000,
        procesador: "Intel Core i5",
        tarjeta_grafica: "NVIDIA GF GTX 1650",
        ram: "8GB",
        almacenamiento: "256GB SSD",
    },
    {
        marca: "HP Omen Max 16",
        categoria: "Gama Media",
        precio: 750000,
        procesador: "AMD Ryzen 7",
        tarjeta_grafica: "NVIDIA GeForce RTX 3060",
        ram: "16GB",
        almacenamiento: "512GB SSD",
    },
    {
        marca: "Razer Blade 16",
        categoria: "Gama Alta",
        precio: 1500000,
        procesador: "Intel Core i7",
        tarjeta_grafica: "NVIDIA GF RTX 4060",
        ram: "32GB",
        almacenamiento: "1TB SSD",
    }
];

//? Creacion del evento de búsqueda en el catálogo
busqueda_catalogo.addEventListener("input", () =>
{
    // * 1. Declaracion de la variable y convertirlo en minúsculas
    let producto_buscador = busqueda_catalogo.value.toLowerCase();

    // * 2.Búsqueda en el catálogo de laptops.
    let resultado_laptops = catalogo_laptops.filter(laptop =>
        laptop.marca.toLowerCase().includes(producto_buscador) ||
        laptop.categoria.toLowerCase().includes(producto_buscador) ||
        laptop.precio.toString().includes(producto_buscador) ||
        laptop.procesador.toLowerCase().includes(producto_buscador) ||
        laptop.tarjeta_grafica.toLowerCase().includes(producto_buscador) ||
        laptop.ram.toLowerCase().includes(producto_buscador) ||
        laptop.almacenamiento.toLowerCase().includes(producto_buscador)
    );

    // * 3. Limpiar el buscaror de resultados anteriores
    busqueda_laptops.innerHTML = "";

    // * 4. Mostrar resultados de laptops en el DOM
    for (let laptop of resultado_laptops)
    {
        busqueda_laptops.innerHTML += `
            <article class="servicio-card">
                <h3>${laptop.marca}</h3>
                <p><strong>Categoría:</strong> ${laptop.categoria}</p>
                <p><strong>Precio:</strong> $${laptop.precio.toLocaleString()}</p>
                <p><strong>Procesador:</strong> ${laptop.procesador}</p>
                <p><strong>Tarjeta Gráfica:</strong> ${laptop.tarjeta_grafica}</p>
                <p><strong>RAM:</strong> ${laptop.ram}</p>
                <p><strong>Almacenamiento:</strong> ${laptop.almacenamiento}</p>
                <button onclick="agregar_carrito({marca: '${laptop.marca}', precio: ${laptop.precio}})">Agregar al Carrito</button>
            </article>
        `;
    }
});



