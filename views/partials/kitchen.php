<?php
// The two order tables of "Ready to Serve".
// Used by the page and by ajax/update_order_status.php, so both look the same.
function kitchen_html($ready, $cooking) {
    ob_start();   // collect the HTML below into a text instead of printing it
    ?>
<div id="kitchen">
<?php if ($ready): ?>
<table>
  <tr><th>Order</th><th>Table</th><th>Customer</th><th>Dishes</th><th>Action</th></tr>
  <?php foreach ($ready as $o): ?>
    <tr><td>#<?= (int)$o['id'] ?></td><td><?= (int)$o['table_no'] ?></td><td><?= h($o['customer']) ?></td><td><?= h($o['items']) ?></td>
      <td><button class="small" data-ajax-post="ajax/update_order_status.php" data-id="<?= (int)$o['id'] ?>" data-to="served">Mark served</button></td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">All served! Nothing is waiting.</p><?php endif; ?>

<h2>In the kitchen</h2>
<?php if ($cooking): ?>
<table>
  <tr><th>Order</th><th>Table</th><th>Dishes</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($cooking as $o): ?>
    <tr><td>#<?= (int)$o['id'] ?></td><td><?= (int)$o['table_no'] ?></td><td><?= h($o['items']) ?></td>
      <td><span class="badge <?= badge_class($o['status']) ?>"><?= h(ucfirst($o['status'])) ?></span></td>
      <td><button class="small" data-ajax-post="ajax/update_order_status.php" data-id="<?= (int)$o['id'] ?>" data-to="<?= $o['status'] === 'pending' ? 'preparing' : 'ready' ?>"><?= $o['status'] === 'pending' ? 'Start cooking' : 'Mark ready' ?></button></td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No orders are being cooked.</p><?php endif; ?>
</div>
<?php
    return ob_get_clean();
}
