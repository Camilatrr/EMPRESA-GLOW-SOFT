<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GlowSkin</title>

    <!-- FUENTES -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>

<header class="header">

    <div class="top-bar">
        <div class="logo">Glow Skin</div>

        <div class="search-box">
            <input type="text" placeholder="Buscar productos...">
        </div>

        <div class="top-actions">
            <a href="Carrito_ProyectoSenaHTML.php" class="cart">
                🛒 <span>0</span>
            </a>
        </div>
    </div>

    <nav class="main-nav">
        <a class="active" href="#">Inicio</a>
        <a href="Productos_ProyectoSenaHTML.php">Productos</a>
        <a href="Login_ProyectoSenaHTML.php">Inicio Sesión</a>
        <a href="#">Información</a>
    </nav>

    <div class="promo-bar">
        Envío gratis por compras superiores a $250.000
    </div>

</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Salud y Belleza para tu Piel</h1>
        <p>
            Dermatología avanzada y tratamientos personalizados para realzar tu belleza natural.
        </p>
        <button class="btn-primary">Consultar con la IA</button>
    </div>
</section>

<!-- SERVICIOS -->
<section class="services">

    <div class="service-card">
        <img src="https://i.imgur.com/2oKxQKp.jpeg">
        <h3>Consulta Dermatológica</h3>
        <a href="#">Ver Tratamientos →</a>
    </div>

    <div class="service-card">
        <img src="https://i.imgur.com/o1Q5f0m.jpeg">
        <h3>Productos de Skincare</h3>
        <a href="Productos_ProyectoSenaHTML.php">Explorar Productos →</a>
    </div>

</section>

<!-- EXPERTOS -->
<section class="experts">
    <img src="https://i.imgur.com/0s0qUO4.jpeg" class="experts-img">

    <div>
        <h2>Expertos en el Cuidado de tu Piel</h2>
        <p>
            Combinamos experiencia médica con tecnología de punta para ofrecer tratamientos personalizados.
        </p>
        <button class="btn-secondary">Conocer más</button>
    </div>
</section>

<!-- TESTIMONIOS -->
<section class="testimonials">
    <h2>Lo que dicen nuestros pacientes</h2>

    <div class="testimonials-grid">

        <div class="testimonial">
            <h4>Ana García</h4>
            <span>Paciente Satisfecha</span>
            <p>"El trato fue increíble y los resultados superaron mis expectativas."</p>
        </div>

        <div class="testimonial">
            <h4>Carlos Pérez</h4>
            <span>Paciente Satisfecho</span>
            <p>"Profesionalismo y tecnología de primera."</p>
        </div>

        <div class="testimonial">
            <h4>Sofía Rodríguez</h4>
            <span>Paciente Satisfecha</span>
            <p>"La atención personalizada marcó la diferencia."</p>
        </div>

    </div>
</section>

</body>
</html>
