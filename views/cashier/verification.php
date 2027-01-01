<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Payment Verification</h1>
<p class="sub">Check customer payment information.</p>

<form method="POST" data-validate novalidate>
  <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
  <label>Bill ID <input type="number" name="bill_id" value="<?= h($form['bill_id']) ?>" min="1" style="width:90px" data-rule="required number" data-low="1"><?= field_error($errors, 'bill_id') ?></label>
  <label>Payment Method
    <select name="method"><option value="cash" <?= $form['method'] === 'cash' ? 'selected' : '' ?>>Cash</option><option value="card" <?= $form['method'] === 'card' ? 'selected' : '' ?>>Card</option><option value="mobile_banking" <?= $form['method'] === 'mobile_banking' ? 'selected' : '' ?>>Mobile banking</option></select><?= field_error($errors, 'method') ?>
  </label>
  <label>Transaction ID <input type="text" name="transaction_id" value="<?= h($form['transaction_id']) ?>" data-rule="txn"><?= field_error($errors, 'transaction_id') ?></label>
  <label>Payment Amount (৳) <input type="number" step="0.01" name="amount" value="<?= h($form['amount']) ?>" style="width:120px" data-rule="required number" data-low="0.01"><?= field_error($errors, 'amount') ?></label>
  <button type="submit" class="small">Verify payment</button>
</form>

<h2>Recently verified</h2>
<?php if ($verified): ?>
<table>
  <tr><th>Bill ID</th><th>Amount</th><th>Method</th><th>Transaction ID</th></tr>
  <?php foreach ($verified as $v): ?>
    <tr><td>#<?= (int)$v['id'] ?></td><td><?= money($v['amount']) ?></td><td><?= h(str_replace('_', ' ', $v['method'])) ?></td><td><?= h($v['transaction_id'] ?? '-') ?></td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">Nothing verified yet.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
