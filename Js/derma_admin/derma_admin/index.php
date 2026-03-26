<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>
<main class="main">
<?php require_once __DIR__ . '/includes/navbar.php'; ?>
<div class="content">
<?php
$page = $_GET['page'] ?? 'home';
$allowed = ['home','usuarios','escaner','diagnosticos','productos','inventario','pedidos','ventas','resenas','perfil'];
if (!in_array($page, $allowed)) $page = 'home';
require __DIR__ . '/pages/' . $page . '.php';
?>
</div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
