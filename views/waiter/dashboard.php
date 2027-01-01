<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Waiter Dashboard</h1>
<p class="sub">Welcome, <?= h($_SESSION['name']) ?>. Here is what needs your attention.</p>

<div class="grid">
  <a class="card link" href="index.php?page=waiter&amp;action=requests"><h3>Open requests</h3><div class="big"><?= (int)$open_requests ?></div></a>
  <a class="card link" href="index.php?page=waiter&amp;action=ready"><h3>Ready to serve</h3><div class="big"><?= (int)$ready_count ?></div></a>
  <a class="card link" href="index.php?page=waiter&amp;action=my_tables"><h3>Busy tables</h3><div class="big"><?= (int)$busy_tables ?></div></a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
