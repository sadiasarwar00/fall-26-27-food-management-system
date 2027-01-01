<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Customer Dashboard</h1>
<p class="sub">Welcome to Khabar Ghor, <?= h($_SESSION['name']) ?>!</p>

<div class="grid">
  <a class="card link" href="index.php?page=customer&amp;action=order_track"><h3>Total Orders</h3><div class="big"><?= (int)$total ?></div></a>
  <a class="card link" href="index.php?page=customer&amp;action=order_track"><h3>Pending Orders</h3><div class="big"><?= (int)$pending ?></div></a>
  <a class="card link" href="index.php?page=customer&amp;action=order_track"><h3>Completed Orders</h3><div class="big"><?= (int)$done ?></div></a>
  <a class="card link" href="index.php?page=customer&amp;action=offers"><h3>Available Offers</h3><div class="big"><?= (int)$offer_count ?></div></a>
</div>

<h2>Recent Orders</h2>
<?php if ($recent): ?>
<table>
  <tr><th>Order ID</th><th>Food</th><th>Price</th><th>Status</th></tr>
  <?php foreach ($recent as $o): ?>
    <tr><td>#<?= (int)$o['id'] ?></td><td><?= h($o['items']) ?></td><td><?= money($o['total_amount']) ?></td>
        <td><span class="badge <?= badge_class($o['status']) ?>"><?= h(ucfirst($o['status'])) ?></span></td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No orders yet. Try Food Search.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
