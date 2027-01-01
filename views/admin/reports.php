<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Reports</h1>
<p class="sub">Best sellers and busy hours.</p>

<h2>Top dishes</h2>
<?php foreach ($dishes as $d): ?>
  <div class="row"><div><?= h($d['name']) ?></div><div class="bar gold"><span style="width:<?= round($d['qty'] / $dishes[0]['qty'] * 100) ?>%"></span></div><div><?= (int)$d['qty'] ?> plates</div></div>
<?php endforeach; ?>
<?php if (!$dishes): ?><p class="sub">No orders yet.</p><?php endif; ?>

<h2>Busy hours</h2>
<?php foreach ($hours as $x): ?>
  <div class="row"><div><?= (int)$x['hour'] ?>:00 to <?= (int)$x['hour'] + 1 ?>:00</div><div class="bar"><span style="width:<?= round($x['orders'] / $hours[0]['orders'] * 100) ?>%"></span></div><div><?= (int)$x['orders'] ?> orders</div></div>
<?php endforeach; ?>
<?php if (!$hours): ?><p class="sub">No orders yet.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
