<?php
session_start();
require_once 'ConexionCDIJS.php';

if (isset($_POST['Registrate'])) {

    $NOMBRE = trim($_POST['NOMBRE']);
    $APELLIDO = trim($_POST['APELLIDO']);
    $TELEFONO = trim($_POST['TELEFONO']);
    $TDC = trim($_POST['TDC']);
    $CC_TI = trim($_POST['CC_TI']);
    $Email = trim($_POST['Email']);
    $Contrasena = trim($_POST['Contraseña']);

    $nombre_completo = $NOMBRE . " " . $APELLIDO;
    $tipo_piel = "Normal";
    $estado = "Activo";

    // Verificar correo
    $sqlCheck = "SELECT id FROM users WHERE correo = ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $Email);
    $stmtCheck->execute();
    $resultadoCheck = $stmtCheck->get_result();

    if ($resultadoCheck->num_rows > 0) {
        echo "Este correo ya está registrado";
        exit();
    }

    // Insertar con documento también
    $sqlInsert = "INSERT INTO users 
    (nombre_completo, apellido, correo, password, telefono, tipo_documento, numero_documento, tipo_piel, estado) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bind_param("sssssssss", $NOMBRE, $APELLIDO, $Email, $Contrasena, $TELEFONO, $TDC, $CC_TI, $tipo_piel, $estado);

    if ($stmtInsert->execute()) {
        header("Location: ../Login_ProyectoSenaHTML.php");
        exit();
    } else {
        echo "Error al registrar usuario: " . $conn->error;
        exit();
    }
}
?>