<?php require_once __DIR__ . '/_helpers.php';
$rows = fetchAll($pdo, "SELECT * FROM products ORDER BY id DESC");
?>
<div class="section-head">
  <h2>Productos</h2>
  <a class="btn" href="#">+ Nuevo producto</a>
</div>
<div class="card table-wrap">
<table>
<thead><tr><th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Marca</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Tipo de piel</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><img src="<?= htmlspecialchars($r['imagen']) ?>" width="50"></td>
<td><?= htmlspecialchars($r['nombre']) ?></td>
<td><?= htmlspecialchars($r['categoria']) ?></td>
<td><?= htmlspecialchars($r['marca']) ?></td>
<td>$<?= number_format($r['precio'],0,',','.') ?></td>
<td><?= (int)$r['stock'] ?></td>
<td><span class="badge"><?= htmlspecialchars($r['estado']) ?></span></td>
<td><?= htmlspecialchars($r['tipo_piel_recomendado']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
