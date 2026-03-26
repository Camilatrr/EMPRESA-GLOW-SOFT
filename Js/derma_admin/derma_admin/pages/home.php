<?php require_once __DIR__ . '/_helpers.php';
$users = fetchOne($pdo, "SELECT COUNT(*) total FROM users")['total'] ?? 0;
$scans = fetchOne($pdo, "SELECT COUNT(*) total FROM scans")['total'] ?? 0;
$sales = fetchOne($pdo, "SELECT COALESCE(SUM(total_pagado),0) total FROM orders WHERE estado IN ('Pagado','En preparación','Enviado','Entregado')")['total'] ?? 0;
$sold = fetchOne($pdo, "SELECT COALESCE(SUM(cantidad),0) total FROM order_items")['total'] ?? 0;
$diagnostics = fetchOne($pdo, "SELECT COUNT(*) total FROM diagnostics")['total'] ?? 0;
?>
<div class="grid cards">
  <div class="card"><h3>Usuarios registrados</h3><p><?= $users ?></p></div>
  <div class="card"><h3>Escaneos faciales</h3><p><?= $scans ?></p></div>
  <div class="card"><h3>Ventas totales</h3><p>$<?= number_format($sales,0,',','.') ?></p></div>
  <div class="card"><h3>Productos vendidos</h3><p><?= $sold ?></p></div>
  <div class="card"><h3>Diagnósticos generados</h3><p><?= $diagnostics ?></p></div>
</div>

<div class="grid two">
  <div class="card"><h3>Ventas mensuales</h3><canvas id="ventasChart"></canvas></div>
  <div class="card"><h3>Tipos de piel detectados</h3><canvas id="pielChart"></canvas></div>
</div>

<script>
window.dashboardCharts = {
  ventas: [500000, 700000, 650000, 1200000, 900000, 1500000, 1800000, 2100000, 1700000, 2300000, 2600000, 3000000],
  piel: { labels: ['Grasa','Mixta','Sensible','Seca','Normal'], values: [28,24,14,18,16] }
}
</script>
