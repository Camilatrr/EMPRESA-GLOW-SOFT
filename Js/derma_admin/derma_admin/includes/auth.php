<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_logged'])) {
    $_SESSION['admin_logged'] = true;
    $_SESSION['admin_name'] = 'Administrador';
}
?>
