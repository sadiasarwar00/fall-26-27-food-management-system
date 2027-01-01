<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Cash Reconciliation</h1>
<p class="sub">Compare expected cash with actual cash received.</p>

<div class="grid"><div class="card"><h3>Expected cash today</h3><div class="big"><?= money($expected) ?></div></div></div>

<h2><?= $edit ? 'Update actual cash' : 'Count the till' ?></h2>
<form method="POST" data-validate novalidate>
  <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <label>Actual Cash (৳) <input type="number" step="0.01" name="actual" value="<?= h($actual) ?>" data-rule="required number"><?= field_error($errors, 'actual') ?></label>
  <button type="submit" class="small"><?= $edit ? 'Update' : 'Save' ?></button>
  <?php if ($edit): ?><a href="index.php?page=cashier&amp;action=reconciliation">Cancel</a><?php endif; ?>
</form>

<h2>Saved records</h2>
<?php if ($records): ?>
<table>
  <tr><th>Date</th><th>Expected</th><th>Actual</th><th>Difference</th><th>Actions</th></tr>
  <?php foreach ($records as $r): ?>
    <tr><td><?= h($r['created_at']) ?></td><td><?= money($r['expected']) ?></td><td><?= money($r['actual']) ?></td>
      <td><span class="badge <?= (float)$r['difference'] == 0 ? 'ok' : 'bad' ?>"><?= money($r['difference']) ?></span></td>
      <td>
        <a href="index.php?page=cashier&amp;action=reconciliation&amp;edit=<?= (int)$r['id'] ?>"><button type="button" class="small">Edit</button></a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this record?');">
          <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
          <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button type="submit" class="small danger">Delete</button>
        </form>
      </td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No records yet.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
