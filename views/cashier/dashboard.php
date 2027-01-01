<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Welcome, <?= h($_SESSION['name']) ?></h1>
<p class="sub">Manage customer bills and payment activities.</p>

<div class="grid">
  <a class="card link" href="index.php?page=cashier&amp;action=bills"><h3>Bills waiting</h3><div class="big"><?= (int)$waiting ?></div></a>
  <a class="card link" href="index.php?page=cashier&amp;action=bills"><h3>Collected today</h3><div class="big"><?= money($collected) ?></div></a>
  <a class="card link" href="index.php?page=cashier&amp;action=reconciliation"><h3>Cash expected</h3><div class="big"><?= money($cash) ?></div></a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
