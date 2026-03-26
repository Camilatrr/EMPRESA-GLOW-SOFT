<?php require_once __DIR__ . '/_helpers.php';
$total = fetchOne($pdo, "SELECT COUNT(*) total FROM scans")['total'] ?? 0;
$today = fetchOne($pdo, "SELECT COUNT(*) total FROM scans WHERE DATE(fecha)=CURDATE()")['total'] ?? 0;
$week = fetchOne($pdo, "SELECT COUNT(*) total FROM scans WHERE YEARWEEK(fecha,1)=YEARWEEK(CURDATE(),1)")['total'] ?? 0;
$rows = fetchAll($pdo, "SELECT s.*, u.nombre_completo usuario FROM scans s LEFT JOIN users u ON s.user_id=u.id ORDER BY s.fecha DESC");
?>
<div class="grid cards">
  <div class="card"><h3>Total escaneos</h3><p><?= $total ?></p></div>
  <div class="card"><h3>Escaneos hoy</h3><p><?= $today ?></p></div>
  <div class="card"><h3>Escaneos esta semana</h3><p><?= $week ?></p></div>
</div>
<div class="alert">⚠️ La IA no reemplaza un dermatólogo. Solo brinda orientación cosmética y sugerencias generales.</div>
<div class="card table-wrap">
<table>
<thead><tr><th>Usuario</th><th>Fecha</th><th>Tipo de piel</th><th>Problemas detectados</th><th>Diagnóstico</th><th>Estado</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td><?= htmlspecialchars($r['usuario'] ?? 'N/A') ?></td>
<td><?= htmlspecialchars($r['fecha']) ?></td>
<td><?= htmlspecialchars($r['tipo_piel_detectado']) ?></td>
<td><?= htmlspecialchars($r['problemas_detectados']) ?></td>
<td><?= htmlspecialchars($r['diagnostico_generado']) ?></td>
<td><span class="badge"><?= htmlspecialchars($r['estado_analisis']) ?></span></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
