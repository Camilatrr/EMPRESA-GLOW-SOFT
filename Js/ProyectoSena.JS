// Animaciones suaves al hacer scroll
document.addEventListener("scroll", () => {
    const elements = document.querySelectorAll(".service-card, .experts, .testimonial");
    const trigger = window.innerHeight * 0.85;

    elements.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if (top < trigger) {
            el.style.transition = "0.7s";
            el.style.transform = "translateY(0)";
            el.style.opacity = "1";
        }
    });
});

// Estado inicial de animación
document.querySelectorAll(".service-card, .experts, .testimonial").forEach(el => {
    el.style.opacity = "0";
    el.style.transform = "translateY(40px)";
});

function agregarAlCarrito(id) {
    let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

    carrito.push(id);

    localStorage.setItem("carrito", JSON.stringify(carrito));

    alert("Producto añadido al carrito");
}
