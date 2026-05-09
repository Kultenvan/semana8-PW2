//* Ejercicio Semana 3: Validar los datos enviados mediante el formulario

//* Su propósito es ejecutarse en el navegador del usuario para asegurar que los datos enviados en el fomulario
//* no sean registros vacíos y que no se envíen a la base de datos "TIENDA"

function validarCliente() {
    //* Se buscan los elementos por su ID para extraer el texto que el usuario escribió y guardarlos
    //* en una variablce local y poder analizarlos

    let nombre = document.getElementById('nombre').value;
    let email = document.getElementById('email').value;
    let direccion = document.getElementById('direccion').value;

    //
    //* Se compara (===) si el resultado es una cadena de texto vacia.
    if (nombre.trim() === "" || email.trim() === "" || direccion.trim() === "") {
        // Muestra la ventana emergente de alerta
        alert("⚠️ Todos los campos (Nombre, Email y Dirección) son obligatorios para el registro  ⚠️");
        return false; // Evita que el formulario envíe los datos.
    }
    return true; // Permite el envío del fomulario y de que los datos llegen a la base de datos
}
