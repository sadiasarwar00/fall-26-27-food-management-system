<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Welcome, Owner</h1>
<p class="sub">Pick a feature below or use the menu on the left.</p>

<div class="grid">
  <a class="card link" href="index.php?page=admin&amp;action=sales"><h3>Sales today</h3><div class="big"><?= money($sales) ?></div><p>Paid bills today</p></a>
  <a class="card link" href="index.php?page=admin&amp;action=staff"><h3>Staff on duty</h3><div class="big"><?= (int)$staff['active'] ?></div><p>Out of <?= (int)$staff['total'] ?></p></a>
  <a class="card link" href="index.php?page=admin&amp;action=reports"><h3>Top dish</h3><div class="big"><?= h($top['name'] ?? '-') ?></div><p><?= (int)($top['qty'] ?? 0) ?> plates sold</p></a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
