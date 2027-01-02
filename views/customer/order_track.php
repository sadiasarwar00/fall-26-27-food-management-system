<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Track Your Order</h1>
<p class="sub">Check your current order status.</p>

<?php $steps = ['pending', 'preparing', 'ready', 'served']; ?>
<?php foreach ($orders as $o): $at = array_search($o['status'], $steps, true); ?>
  <div class="card wide">
    <h3>Order #<?= (int)$o['id'] ?> - Table <?= (int)$o['table_no'] ?> - <?= money($o['total_amount']) ?></h3>
    <p><?= h($o['items']) ?></p>
    <?php if ($o['status'] === 'cancelled'): ?>
      <span class="badge bad">Cancelled</span>
    <?php else: ?>
      <ol class="steps">
        <?php foreach ($steps as $i => $s): ?>
          <li class="<?= $i < $at ? 'done' : ($i === $at ? 'current' : '') ?>"><?= ucfirst($s) ?></li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
    <?php if ($o['status'] === 'pending'): ?>
      <form method="POST" class="inline" onsubmit="return confirm('Cancel this order?');">
        <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
        <input type="hidden" name="action" value="cancel"><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
        <button type="submit" class="small danger">Cancel order</button>
      </form>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
<?php if (!$orders): ?><p class="sub">You have not placed an order yet.</p><?php endif; ?>
<a href="index.php?page=customer&amp;action=order_track"><button type="button" class="secondary small">Refresh</button></a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
