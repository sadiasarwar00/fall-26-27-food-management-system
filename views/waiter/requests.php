<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Customer Requests</h1>
<p class="sub">Add, update, finish or delete a request from a table.</p>

<form method="POST" data-validate novalidate>
  <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <label>Table <input type="number" name="table_no" min="1" style="width:70px" value="<?= h($form['table_no'] ?? '') ?>" data-rule="required number" data-low="1"><?= field_error($errors, 'table_no') ?></label>
  <label>Request <input type="text" name="request" size="30" value="<?= h($form['request'] ?? '') ?>" data-rule="required" data-min="3" data-max="120"><?= field_error($errors, 'request') ?></label>
  <?php if ($edit): ?>
    <label>Status <select name="status"><option value="open" <?= $form['status'] === 'open' ? 'selected' : '' ?>>Open</option><option value="done" <?= $form['status'] === 'done' ? 'selected' : '' ?>>Done</option></select></label>
  <?php endif; ?>
  <button type="submit" class="small"><?= $edit ? 'Update' : 'Add' ?></button>
  <?php if ($edit): ?><a href="index.php?page=waiter&amp;action=requests">Cancel</a><?php endif; ?>
</form>

<form method="GET" class="toolbar">
  <input type="hidden" name="page" value="waiter"><input type="hidden" name="action" value="requests">
  <input type="search" name="keyword" value="<?= h($keyword) ?>" placeholder="Search requests..."> <button type="submit" class="small">Search</button>
</form>

<?php if ($requests): ?>
<table>
  <tr><th>Table</th><th>Request</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($requests as $r): ?>
    <tr><td>Table <?= (int)$r['table_no'] ?></td><td><?= h($r['request']) ?></td>
      <td><span class="badge <?= badge_class($r['status']) ?>"><?= h(ucfirst($r['status'])) ?></span></td>
      <td>
        <a href="index.php?page=waiter&amp;action=requests&amp;edit=<?= (int)$r['id'] ?>"><button type="button" class="small">Edit</button></a>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this request?');">
          <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
          <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button type="submit" class="small danger">Delete</button>
        </form>
      </td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No requests found.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
