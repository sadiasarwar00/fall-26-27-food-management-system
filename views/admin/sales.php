<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Sales Overview</h1>
<p class="sub">How the restaurant is doing (paid bills).</p>

<?php
$week = array_sum(array_column($days, 'total'));
$bills = array_sum(array_column($days, 'bills'));
$best = $days ? max(array_column($days, 'total')) : 0;
?>
<div class="grid">
  <div class="card"><h3>Last 7 sales days</h3><div class="big"><?= money($week) ?></div></div>
  <div class="card"><h3>Paid bills</h3><div class="big"><?= (int)$bills ?></div></div>
  <div class="card"><h3>Average bill</h3><div class="big"><?= money($bills ? $week / $bills : 0) ?></div></div>
</div>

<h2>By day</h2>
<?php foreach ($days as $d): ?>
  <div class="row"><div><?= h(date('D, d M', strtotime($d['day']))) ?></div>
    <div class="bar"><span style="width:<?= $best ? round($d['total'] / $best * 100) : 0 ?>%"></span></div>
    <div><?= money($d['total']) ?></div></div>
<?php endforeach; ?>
<?php if (!$days): ?><p class="sub">No paid bills yet.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
