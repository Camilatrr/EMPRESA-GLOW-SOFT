<?php
session_start();
require_once 'ConexionCDIJS.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ==========================
    // 1. BUSCAR SI ES ADMIN
    // ==========================
    $sqlAdmin = "SELECT * FROM admins WHERE correo = ? OR usuario = ?";
    $stmtAdmin = $conn->prepare($sqlAdmin);
    $stmtAdmin->bind_param("ss", $email, $email);
    $stmtAdmin->execute();
    $resultadoAdmin = $stmtAdmin->get_result();

    if ($resultadoAdmin->num_rows > 0) {
        $admin = $resultadoAdmin->fetch_assoc();

        if ($password === $admin['password']) {
            $_SESSION['ADMIN_ID'] = $admin['id'];
            $_SESSION['ADMIN_NOMBRE'] = $admin['nombre'];
            $_SESSION['ADMIN_CORREO'] = $admin['correo'];
            $_SESSION['ROL'] = 'ADMIN';

            header("Location: /PROYECTOSENA/derma_admin/pages/home.php");
            exit();
        } else {
            echo "Clave incorrecta";
            exit();
        }
    }

    // ==========================
    // 2. SI NO ES ADMIN, BUSCAR USUARIO NORMAL
    // ==========================
    $sqlUser = "SELECT * FROM users WHERE correo = ?";
    $stmtUser = $conn->prepare($sqlUser);
    $stmtUser->bind_param("s", $email);
    $stmtUser->execute();
    $resultadoUser = $stmtUser->get_result();

    if ($resultadoUser->num_rows > 0) {
        $usuario = $resultadoUser->fetch_assoc();

        if ($password === $usuario['password']) {
            $_SESSION['USER_ID'] = $usuario['id'];
            $_SESSION['USER_NOMBRE'] = $usuario['nombre_completo'];
            $_SESSION['USER_CORREO'] = $usuario['correo'];
            $_SESSION['ROL'] = 'USER';

            header("Location: /PROYECTO%20SENA/ProyectoSenaHTML.php");
            exit();
        } else {
            echo "Clave incorrecta";
            exit();
        }
    } else {
        echo "El usuario no existe";
        exit();
    }
}