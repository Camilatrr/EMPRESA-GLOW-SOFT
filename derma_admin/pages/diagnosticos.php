<?php require_once __DIR__ . '/_helpers.php';
$total = fetchOne($pdo, "SELECT COUNT(*) total FROM diagnostics")['total'] ?? 0;
$rows = fetchAll($pdo, "SELECT d.*, u.nombre_completo usuario FROM diagnostics d LEFT JOIN users u ON d.user_id=u.id ORDER BY d.fecha DESC");
?>
<div class="grid cards">
  <div class="card"><h3>Diagnósticos totales</h3><p><?= $total ?></p></div>
  <div class="card"><h3>Por día</h3><p><?= fetchOne($pdo, "SELECT COUNT(*) total FROM diagnostics WHERE DATE(fecha)=CURDATE()")['total'] ?? 0 ?></p></div>
  <div class="card"><h3>Por semana</h3><p><?= fetchOne($pdo, "SELECT COUNT(*) total FROM diagnostics WHERE YEARWEEK(fecha,1)=YEARWEEK(CURDATE(),1)")['total'] ?? 0 ?></p></div>
  <div class="card"><h3>Por mes</h3><p><?= fetchOne($pdo, "SELECT COUNT(*) total FROM diagnostics WHERE MONTH(fecha)=MONTH(CURDATE()) AND YEAR(fecha)=YEAR(CURDATE())")['total'] ?? 0 ?></p></div>
</div>
<div class="card"><h3>Problemas frecuentes</h3><canvas id="diagChart"></canvas></div>
<div class="card table-wrap">
<table>
<thead><tr><th>Usuario</th><th>Fecha</th><th>Tipo de piel</th><th>Problemas</th><th>Severidad</th><th>¿Generó compra?</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['usuario'] ?? 'N/A') ?></td>
<td><?= htmlspecialchars($r['fecha']) ?></td>
<td><?= htmlspecialchars($r['tipo_piel']) ?></td>
<td><?= htmlspecialchars($r['problemas_detectados']) ?></td>
<td><?= htmlspecialchars($r['severidad']) ?></td>
<td><?= $r['genero_compra'] ? 'Sí' : 'No' ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<script>
window.diagData = [18, 12, 8, 10, 9, 7];
</script>
