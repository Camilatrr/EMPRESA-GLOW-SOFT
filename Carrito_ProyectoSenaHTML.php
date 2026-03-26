<?php
// INICIAMOS SESIÓN Y PROTEGEMOS LA PÁGINA
session_start();

// Validamos si el usuario ha iniciado sesión (por ID)
if (!isset($_SESSION['ID'])) {
    header("Location: Login_ProyectoSenaHTML.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Carrito | DermaClinic</title>

    <link rel="stylesheet" href="CSS/base.css" />
    <link rel="stylesheet" href="CSS/navbar.css" />
    <link rel="stylesheet" href="CSS/cart.css" />
</head>
<body>

<header class="header">

    <div class="top-bar">
        <div class="logo">DermaClinic</div>

        <div class="search-box">
            <input type="text" placeholder="Buscar productos..." />
        </div>

        <div class="top-actions">
            <a href="Carrito_ProyectoSenaHTML.php" class="cart">
                🛒 <span id="cartCount">0</span>
            </a>
        </div>
    </div>

    <nav class="main-nav">
        <a href="ProyectoSenaHTML.php">Inicio</a>
        <a href="Productos_ProyectoSenaHTML.php">Productos</a>
        <a href="#">Consulta</a>
        <a href="#">Información</a>
    </nav>

    <div class="promo-bar">
        Envío gratis por compras superiores a $250.000
    </div>

</header>

<main class="cart-container" role="main" aria-labelledby="titulo-carrito">
    <h1 id="titulo-carrito" class="cart-title">Mi Carrito</h1>

    <section class="cart-layout">
        <div class="cart-items" id="lista-carrito" aria-live="polite">
            <p style="color:#666;">Tu carrito está vacío.</p>
        </div>

        <aside class="cart-summary" aria-labelledby="resumen-titulo">
            <h2 id="resumen-titulo" style="margin:0 0 12px 0;">Resumen del pedido</h2>

            <div class="summary-row">
                <span>Subtotal:</span>
                <span id="subtotal">$0</span>
            </div>

            <div class="summary-row">
                <span>IVA (19%):</span>
                <span id="iva">$0</span>
            </div>

            <div class="summary-row" style="font-weight:bold; font-size:18px;">
                <span>Total:</span>
                <span id="total">$0</span>
            </div>

            <button class="checkout-btn" id="checkoutBtn">Finalizar compra</button>
        </aside>
    </section>
</main>

<script src="Js/CarritoSena.JS"></script>
</body>
</html>