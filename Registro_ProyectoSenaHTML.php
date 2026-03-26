<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RegistroSenaCDIJS</title>
    <link rel="stylesheet" href="CSS/Registro_ProyectoSenaCSS.css">
</head>
<body>
    <div class="Form-box">
        <form action="php/Login_Register.php" method="post">
                <h2>Registro</h2>
                <p class="msg"></p>
                <div class="form-group">
                    <input type="text" placeholder="Pon tu nombre" class="form-control" required name="NOMBRE">
                </div>
                <div class="form-group">
                    <input type="text" placeholder="Pon tu apellido" class="form-control" required name="APELLIDO">
                </div>
                <div class="form-group">
                    <input type="text" placeholder="Pon tu # de telefono" class="form-control" name="TELEFONO">
                </div>
                <div class="form-group">
                    <label>Tipo de documento</label>
                    <select name="TDC" required class="form-control">
                        <option value="">Seleccione su tipo de documento</option>
                        <option value="CC">CC</option>
                        <option value="TI">TI</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" placeholder="Pon tu CC O TI" class="form-control" required name="CC_TI">
                </div>
                <div class="form-group">
                    <input type="email" placeholder="Pon tu email" class="form-control" name="Email">
                </div>
                <div class="form-group">
                    <input type="password" placeholder="Pon tu contraseña" class="form-control" required name="Contraseña">
                </div>
                <div class="form-group">
                    <select name="rol" id="" class="form-control">
                        <option value="">--Selecciona un rol--</option>
                        <option value="ADMIN">Administrador</option>
                        <option value="VISITANTE">Usuario</option>
                    </select>
                </div>
                <input type="submit" value="Registrate" name="Registrate">
            <p>Ya tienes una cuenta?<a href="Login_ProyectoSenaHTML.php">Ir a Login</a></p>
        </form>
    </div>
</body>
</html>