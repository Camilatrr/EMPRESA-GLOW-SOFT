<?php
session_start();

// Validar si el usuario está logueado
if (!isset($_SESSION['ID'])) {
    header("Location: Login_ProyectoSenaHTML.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Consulta con la IA | DermaClinic</title>

    <link rel="stylesheet" href="CSS/base.css" />
    <link rel="stylesheet" href="CSS/navbar.css" />
    <link rel="stylesheet" href="CSS/consultaIA.css" />
    <!-- Agrega aquí tu CSS específico para esta página si tienes -->
</head>
<body>

<header class="header">
    <div class="top-bar">
        <div class="logo">DermaClinic</div>

        

        <div class="top-actions">
            
            <a href="cerrarSesion.php">Cerrar sesión</a>
        </div>
    </div>

    <nav class="main-nav">
        <a href="ProyectoSenaHTML.php">Inicio</a>
        <a href="Productos_ProyectoSenaHTML.php">Productos</a>
        <a href="ConsultaIA.php" class="active">Consulta IA</a>
        <a href="#">Información</a>
    </nav>

    <
</header>

<main class="consulta-ia-container">
    <h1>Consulta con la IA</h1>
    <p>Aquí podrás realizar tu consulta personalizada con inteligencia artificial para tu piel.</p>

    <!-- Ejemplo básico de formulario o sección de consulta -->
    <form id="consultaForm">
        <label for="consulta">Describe tu problema o consulta:</label><br/>
        <textarea id="consulta" name="consulta" rows="5" cols="50" required></textarea><br/><br/>
        <button type="submit">Enviar Consulta</button>
    </form>

    <div id="respuestaIA" style="margin-top:20px; font-style: italic;"></div>
</main>

<script>
// Ejemplo muy básico para simular respuesta IA
document.getElementById('consultaForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const textoConsulta = document.getElementById('consulta').value.trim();

    if (textoConsulta.length === 0) {
        alert('Por favor, escribe tu consulta.');
        return;
    }

    // Aquí puedes agregar llamada a backend o API real de IA
    document.getElementById('respuestaIA').textContent = 'Procesando tu consulta, por favor espera...';

    setTimeout(() => {
        // Simulación respuesta IA
        document.getElementById('respuestaIA').textContent = `Respuesta IA simulada para: "${textoConsulta}"`;
    }, 1500);
});
</script>

</body>
</html>