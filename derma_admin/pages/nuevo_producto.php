<?php
session_start();

if (!isset($_SESSION['user_id']) || strtoupper($_SESSION['rol']) !== 'ADMIN') {
    header("Location: ../../login_form.php");
    exit;
}
?>

<h2>Nuevo producto</h2>

<form action="../actions/guardar_producto.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required><br><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea><br><br>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required><br><br>
    <input type="number" name="stock" placeholder="Stock" required><br><br>
    <input type="text" name="categoria" placeholder="Categoría"><br><br>
    <button type="submit">Guardar</button>
</form>