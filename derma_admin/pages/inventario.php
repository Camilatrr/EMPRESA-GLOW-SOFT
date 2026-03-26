<?php require_once __DIR__ . '/_helpers.php';
$rows = fetchAll($pdo, "SELECT nombre, stock, CASE WHEN stock=0 THEN 'Agotado' WHEN stock<=5 THEN 'Bajo' ELSE 'Normal' END estado FROM products ORDER BY stock ASC");
?>
<div class="card table-wrap">
<table>
<thead><tr><th>Producto</th><th>Stock actual</th><th>Stock mínimo</th><th>Estado</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['nombre']) ?></td>
<td><?= (int)$r['stock'] ?></td>
<td>5</td>
<td><span class="badge <?= strtolower($r['estado']) ?>"><?= htmlspecialchars($r['estado']) ?></span></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
