<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['user_id']) || strtoupper($_SESSION['rol']) !== 'ADMIN') {
    header("Location: ../../login_form.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Productos</h2>
<a href="nuevo_producto.php">+ Nuevo producto</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Categoría</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($productos as $producto): ?>
    <tr>
        <td><?= $producto['id'] ?></td>
        <td><?= htmlspecialchars($producto['nombre']) ?></td>
        <td>$<?= number_format($producto['precio'], 2) ?></td>
        <td><?= $producto['stock'] ?></td>
        <td><?= htmlspecialchars($producto['categoria']) ?></td>
        <td><?= htmlspecialchars($producto['estado']) ?></td>
        <td>
            <a href="editar_producto.php?id=<?= $producto['id'] ?>">Editar</a> |
            <a href="../actions/eliminar_producto.php?id=<?= $producto['id'] ?>" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
