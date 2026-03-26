<?php require_once __DIR__ . '/_helpers.php';
$avgProducts = fetchOne($pdo, "SELECT COALESCE(AVG(calificacion),0) total FROM reviews WHERE tipo='Producto'")['total'] ?? 0;
$avgScan = fetchOne($pdo, "SELECT COALESCE(AVG(calificacion),0) total FROM reviews WHERE tipo='Escaner'")['total'] ?? 0;
$avgPlatform = fetchOne($pdo, "SELECT COALESCE(AVG(calificacion),0) total FROM reviews WHERE tipo='Plataforma'")['total'] ?? 0;
$avgGeneral = fetchOne($pdo, "SELECT COALESCE(AVG(calificacion),0) total FROM reviews")['total'] ?? 0;
$sat = round(($avgGeneral / 5) * 100, 1);
$rows = fetchAll($pdo, "SELECT r.*, u.nombre_completo usuario FROM reviews r LEFT JOIN users u ON r.user_id=u.id ORDER BY r.fecha DESC");
?>
<div class="grid cards">
  <div class="card"><h3>Calificación productos</h3><p><?= number_format($avgProducts,1) ?>/5</p></div>
  <div class="card"><h3>Calificación escáner</h3><p><?= number_format($avgScan,1) ?>/5</p></div>
  <div class="card"><h3>Calificación plataforma</h3><p><?= number_format($avgPlatform,1) ?>/5</p></div>
  <div class="card"><h3>Satisfacción</h3><p><?= $sat ?>%</p></div>
</div>
<div class="card table-wrap">
<table>
<thead><tr><th>Usuario</th><th>Tipo</th><th>Calificación</th><th>Comentario</th><th>Leída</th><th>Fecha</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['usuario'] ?? 'N/A') ?></td>
<td><?= htmlspecialchars($r['tipo']) ?></td>
<td><?= (int)$r['calificacion'] ?>/5</td>
<td><?= htmlspecialchars($r['comentario']) ?></td>
<td><?= $r['leida'] ? 'Sí' : 'No' ?></td>
<td><?= htmlspecialchars($r['fecha']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
