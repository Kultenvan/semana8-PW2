//* Ejercicio Semana 3: Validar los datos enviados mediante el formulario

//* Su propósito es ejecutarse en el navegador del usuario para asegurar que los datos enviados en el fomulario
//* no sean registros vacíos y que no se envíen a la base de datos "TIENDA"


function validar_producto(event) {
    // 1. Capturamos los valores como cadenas de texto
    let nombre = document.getElementById('nombre').value;
    let precio = document.getElementById('precio').value;
    let stock = document.getElementById('stock').value;
    let descripcion = document.getElementById('descripcion').value;

    // 2. Validamos que no estén vacíos.
    // Ahora .trim() no dará error porque todas las variables son texto.
    if (nombre.trim() === "" || precio.trim() === "" || stock.trim() === "" || descripcion.trim() === "") {
        alert("⚠️ Todos los campos son obligatorios para el registro ⚠️");
        // Evitamos que el formulario se envíe si hay campos vacíos
        return false;
    }
    return true; // Permite el envío del fomulario y de que los datos llegen a la base de datos
}

