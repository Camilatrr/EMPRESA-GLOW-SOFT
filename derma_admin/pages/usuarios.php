<?php require_once __DIR__ . '/_helpers.php';
$rows = fetchAll($pdo, "SELECT * FROM users ORDER BY fecha_registro DESC");
?>
<div class="section-head"><h2>Usuarios</h2><input class="search" id="tableSearch" placeholder="Buscar por nombre o correo"></div>
<div class="card table-wrap">
<table id="usersTable">
  <thead><tr><th>Nombre</th><th>Correo</th><th>Tipo de piel</th><th>Estado</th><th>Fecha registro</th></tr></thead>
  <tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['nombre_completo']) ?></td>
      <td><?= htmlspecialchars($r['correo']) ?></td>
      <td><?= htmlspecialchars($r['tipo_piel']) ?></td>
      <td><span class="badge"><?= htmlspecialchars($r['estado']) ?></span></td>
      <td><?= htmlspecialchars($r['fecha_registro']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
