<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Bills to Collect</h1>
<p class="sub">Customer bills and their payment information.</p>

<form method="GET" class="toolbar">
  <input type="hidden" name="page" value="cashier"><input type="hidden" name="action" value="bills">
  <input type="search" name="keyword" value="<?= h($keyword) ?>" placeholder="Search by customer, method or status..."> <button type="submit" class="small">Search</button>
</form>

<h2>Customer Bill List</h2>
<?php if ($bills): ?>
<table>
  <tr><th>Bill ID</th><th>Customer</th><th>Table</th><th>Amount</th><th>Payment Method</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($bills as $b): ?>
    <?= bill_row_html($b) ?>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No bills found.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
