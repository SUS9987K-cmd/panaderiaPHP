function mensajeBienvenida() {
    alert("¡Bienvenido a Dulce Tentación!");
}

function seleccionarProducto(nombre) {
    const selectProducto = document.getElementById("producto");
    if (selectProducto) {
        selectProducto.value = nombre;
    }
    alert("Has seleccionado: " + nombre);
}

function ampliarImagen(imagen) {
    let visor = document.getElementById("visor");
    let imagenAmpliada = document.getElementById("imagen-ampliada");
    if (visor && imagenAmpliada) {
        visor.style.display = "flex";
        imagenAmpliada.src = imagen.src;
        imagenAmpliada.alt = imagen.alt;
    }
}

function cerrarImagen() {
    let visor = document.getElementById("visor");
    if (visor) {
        visor.style.display = "none";
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const formPedido = document.getElementById("formPedido");
    if (formPedido) {
        formPedido.addEventListener("submit", function (event) {
            event.preventDefault();
            let nombre = document.getElementById("nombre").value;
            let producto = document.getElementById("producto").value;
            let cantidad = document.getElementById("cantidad").value;
            alert("Gracias " + nombre + ". Tu pedido de " + cantidad + " " + producto + " ha sido registrado.");
        });
    }
});