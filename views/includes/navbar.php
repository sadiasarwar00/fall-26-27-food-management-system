<?php
$role = $_SESSION['role'];
$menus = [
    'admin'    => ['dashboard' => 'Dashboard', 'sales' => 'Sales Overview', 'staff' => 'Staff Overview', 'reports' => 'Reports'],
    'customer' => ['dashboard' => 'Dashboard', 'food_search' => 'Food Search', 'order_track' => 'Order Track', 'offers' => 'Offers & Combos', 'reviews' => 'Reviews'],
    'waiter'   => ['dashboard' => 'Dashboard', 'my_tables' => 'My Tables', 'requests' => 'Customer Requests', 'ready' => 'Ready to Serve'],
    'cashier'  => ['dashboard' => 'Dashboard', 'bills' => 'Bills to Collect', 'verification' => 'Payment Verification', 'reconciliation' => 'Cash Reconciliation'],
];
$current = $_GET['action'] ?? 'dashboard';
?>
<nav class="sidebar">
  <div class="brand">Khabar Ghor</div>
  <div class="role"><?= h(ucfirst($role)) ?> panel - <?= h($_SESSION['name']) ?></div>
  <?php foreach ($menus[$role] as $key => $label): ?>
    <a href="index.php?page=<?= h($role) ?>&amp;action=<?= h($key) ?>" class="<?= $current === $key ? 'active' : '' ?>"><?= h($label) ?></a>
  <?php endforeach; ?>
  <a href="index.php?page=logout">Log out</a>
</nav>
