let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

const contenedor = document.getElementById("lista-carrito");
const subtotalEl = document.getElementById("subtotal");
const ivaEl = document.getElementById("iva");
const totalEl = document.getElementById("total");
const cartCount = document.getElementById("cartCount");

function guardarCarrito() {
    localStorage.setItem("carrito", JSON.stringify(carrito));
}

function mostrarCarrito() {
    contenedor.innerHTML = "";

    if (carrito.length === 0) {
        contenedor.innerHTML = "<p style='color:#666;'>Tu carrito está vacío.</p>";
        actualizarResumen();
        return;
    }

    carrito.forEach((producto, index) => {
        contenedor.innerHTML += `
            <div class="producto-carrito">
                <p><strong>${producto.nombre}</strong></p>
                <p>Precio: $${producto.precio}</p>
                <button onclick="eliminarProducto(${index})">Eliminar</button>
            </div>
        `;
    });

    actualizarResumen();
}

function eliminarProducto(index) {
    carrito.splice(index, 1);
    guardarCarrito();
    mostrarCarrito();
}

function actualizarResumen() {
    let subtotal = carrito.reduce((acc, prod) => acc + prod.precio, 0);
    let iva = subtotal * 0.19;
    let total = subtotal + iva;

    subtotalEl.textContent = `$${subtotal.toLocaleString()}`;
    ivaEl.textContent = `$${iva.toLocaleString()}`;
    totalEl.textContent = `$${total.toLocaleString()}`;

    if (cartCount) {
        cartCount.textContent = carrito.length;
    }
}

mostrarCarrito();