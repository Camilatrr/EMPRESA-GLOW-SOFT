<?php require_once __DIR__ . '/_helpers.php';
$rows = fetchAll($pdo, "SELECT o.*, u.nombre_completo cliente FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.fecha DESC");
?>
<div class="card table-wrap">
<table>
<thead><tr><th>ID</th><th>Cliente</th><th>Total pagado</th><th>Método</th><th>Estado</th><th>Fecha</th></tr></thead>
<tbody>
<?php foreach($rows as $r): ?>
<tr>
<td>#<?= (int)$r['id'] ?></td>
<td><?= htmlspecialchars($r['cliente'] ?? 'N/A') ?></td>
<td>$<?= number_format($r['total_pagado'],0,',','.') ?></td>
<td><?= htmlspecialchars($r['metodo_pago']) ?></td>
<td><span class="badge"><?= htmlspecialchars($r['estado']) ?></span></td>
<td><?= htmlspecialchars($r['fecha']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
