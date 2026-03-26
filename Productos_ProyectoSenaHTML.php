<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Productos | DermaClinic</title>

    <link rel="stylesheet" href="CSS/base.css" />
    <link rel="stylesheet" href="CSS/navbar.css" />
    <link rel="stylesheet" href="CSS/products.css" />
    <html lang="es">

    <!-- FUENTES -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>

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
        <a href="Productos_ProyectoSenaHTML.php" class="active">Productos</a>
        <a href="#">Consulta</a>
        <a href="#">Información</a>
    </nav>

    <div class="promo-bar">
        Envío gratis por compras superiores a $250.000
    </div>

</header>

<div class="products-container">

    <aside class="sidebar">
        <h3>Filters</h3>

        <div class="sidebar-section">
            <h4>Categories</h4>
            <label><input type="checkbox" /> Cleansers</label>
            <label><input type="checkbox" /> Serums</label>
            <label><input type="checkbox" /> Moisturizers</label>
            <label><input type="checkbox" /> Sunscreens</label>
        </div>

        <div class="sidebar-section">
            <h4>Skin Concern</h4>
            <label><input type="checkbox" /> Acne</label>
            <label><input type="checkbox" /> Dryness</label>
            <label><input type="checkbox" /> Anti-aging</label>
        </div>

        <div class="sidebar-section">
            <h4>Price Range</h4>
            <input type="range" min="10" max="100" value="40" />
        </div>
    </aside>

    <main class="products-section">
        <div class="products-header">
            <div>
                <h2>Our Products</h2>
                <p>Find the perfect solution for your skin’s needs.</p>
            </div>

            <select class="sort-select">
                <option>Sort by:</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Rating</option>
            </select>
        </div>

        <div class="products-grid">
            <div class="product-card">
                <img src="https://i.imgur.com/C7ogW7E.jpeg" alt="" />
                <h3>Hydrating Hyaluronic Acid Serum</h3>
                <p>For intense hydration</p>
                <span class="price">$28.00</span>
                <button onclick="agregarAlCarrito(1)">Añadir al Carrito</button>
            </div>

            <div class="product-card">
                <img src="https://i.imgur.com/0f6xw7M.jpeg" alt="" />
                <h3>Gentle Foaming Cleanser</h3>
                <p>For all skin types</p>
                <span class="price">$22.00</span>
                <button onclick="agregarAlCarrito(2)">Añadir al Carrito</button>
            </div>

            <div class="product-card">
                <img src="https://i.imgur.com/sUNGkW0.jpeg" alt="" />
                <h3>Daily SPF 50 Moisturizer</h3>
                <p>Broad spectrum protection</p>
                <span class="price">$35.00</span>
                <button onclick="agregarAlCarrito(3)">Añadir al Carrito</button>
            </div>

            <div class="product-card">
                <img src="https://i.imgur.com/3d3wBq1.jpeg" alt="" />
                <h3>Retinol Night Cream</h3>
                <p>Reduces fine lines</p>
                <span class="price">$45.00</span>
                <button onclick="agregarAlCarrito(4)">Añadir al Carrito</button>
            </div>

            <div class="product-card">
                <img src="https://i.imgur.com/gypDXxL.jpeg" alt="" />
                <h3>Vitamin C Brightening Serum</h3>
                <p>Fades dark spots</p>
                <span class="price">$32.00</span>
                <button onclick="agregarAlCarrito(5)">Añadir al Carrito</button>
            </div>

            <div class="product-card">
                <img src="https://i.imgur.com/uHZnT00.jpeg" alt="" />
                <h3>Salicylic Acid Acne Treatment</h3>
                <p>Cleans & prevents breakouts</p>
                <span class="price">$19.00</span>
                <button onclick="agregarAlCarrito(6)">Añadir al Carrito</button>
            </div>
        </div>

        <div class="pagination">
            <button class="page active">1</button>
            <button class="page">2</button>
            <button class="page">3</button>
            <span>...</span>
            <button class="page">10</button>
        </div>
    </main>
</div>
<script src="Js/productocarrito.js"></script>


</body>
</html>

