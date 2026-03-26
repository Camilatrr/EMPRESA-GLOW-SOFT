<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="CSS/Login_ProyectoSenaCSS.css">
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <form action="php/procesador_login.php" method="post">
               <h2>Iniciar Sesión</h2>
               <input type="email" placeholder="Correo" name="email">
               <input type="password" name="password" id="" placeholder="Contraseña">
               <input type="submit" value="Entrar" name="login">
               <p>¿No tenés cuenta? <a href="Registro_ProyectoSenaHTML.php">Registrate</a></p>
            </form>
        </div>
    </div>
</body>
</html>

