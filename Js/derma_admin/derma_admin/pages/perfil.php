<?php require_once __DIR__ . '/_helpers.php';
$admin = fetchOne($pdo, "SELECT * FROM admins LIMIT 1");
?>
<div class="card profile-grid">
  <div>
    <img src="https://via.placeholder.com/120" class="avatar">
    <button class="btn">Cambiar foto</button>
  </div>
  <div>
    <h2>Perfil del Administrador</h2>
    <form class="form-grid">
      <input value="<?= htmlspecialchars($admin['nombre'] ?? 'Administrador') ?>" placeholder="Nombre completo">
      <input value="<?= htmlspecialchars($admin['correo'] ?? '') ?>" placeholder="Correo">
      <input value="<?= htmlspecialchars($admin['telefono'] ?? '') ?>" placeholder="Teléfono">
      <input value="<?= htmlspecialchars($admin['cargo'] ?? '') ?>" placeholder="Cargo">
      <input value="<?= htmlspecialchars($admin['usuario'] ?? '') ?>" placeholder="Usuario">
      <textarea placeholder="Biografía corta"><?= htmlspecialchars($admin['biografia'] ?? '') ?></textarea>
      <input type="password" placeholder="Contraseña actual">
      <input type="password" placeholder="Nueva contraseña">
      <input type="password" placeholder="Confirmar nueva contraseña">
      <select><option>Tema claro</option><option>Tema oscuro</option></select>
      <select><option>Español</option><option>English</option></select>
      <select><option>Notificaciones activadas</option><option>Notificaciones desactivadas</option></select>
      <div class="actions"><button class="btn" type="button">Guardar cambios</button><button class="btn secondary" type="button">Cancelar</button></div>
    </form>
  </div>
</div>
