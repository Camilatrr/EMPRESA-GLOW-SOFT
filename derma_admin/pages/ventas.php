<?php require_once __DIR__ . '/_helpers.php';
$total = fetchOne($pdo, "SELECT COALESCE(SUM(total_pagado),0) total FROM orders WHERE estado IN ('Pagado','En preparación','Enviado','Entregado')")['total'] ?? 0;
$daily = fetchOne($pdo, "SELECT COALESCE(SUM(total_pagado),0) total FROM orders WHERE DATE(fecha)=CURDATE()")['total'] ?? 0;
$monthly = fetchOne($pdo, "SELECT COALESCE(SUM(total_pagado),0) total FROM orders WHERE MONTH(fecha)=MONTH(CURDATE()) AND YEAR(fecha)=YEAR(CURDATE())")['total'] ?? 0;
$avg = fetchOne($pdo, "SELECT COALESCE(AVG(total_pagado),0) total FROM orders")['total'] ?? 0;
?>
<div class="grid cards">
  <div class="card"><h3>Ventas totales</h3><p>$<?= number_format($total,0,',','.') ?></p></div>
  <div class="card"><h3>Ventas diarias</h3><p>$<?= number_format($daily,0,',','.') ?></p></div>
  <div class="card"><h3>Ventas mensuales</h3><p>$<?= number_format($monthly,0,',','.') ?></p></div>
  <div class="card"><h3>Ingreso promedio por pedido</h3><p>$<?= number_format($avg,0,',','.') ?></p></div>
</div>
<div class="card"><h3>Rendimiento de ventas</h3><canvas id="ventasPageChart"></canvas></div>
<script>window.ventasPage=[800000,950000,1200000,1300000,1100000,1700000,2100000,2500000,1900000,2300000,2800000,3200000];</script>
