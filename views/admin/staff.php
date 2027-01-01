<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Staff Overview</h1>
<p class="sub">Add, update, suspend or delete waiters and cashiers.</p>

<h2><?= $edit ? 'Edit staff member' : 'Add staff member' ?></h2>
<form method="POST" data-validate novalidate>
  <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <label>Name <input type="text" name="name" value="<?= h($form['name'] ?? '') ?>" data-rule="required" data-min="3"><?= field_error($errors, 'name') ?></label>
  <label>Phone <input type="tel" name="phone" value="<?= h($form['phone'] ?? '') ?>" placeholder="01XXXXXXXXX" data-rule="required phone"><?= field_error($errors, 'phone') ?></label>
  <label>Shift <input type="text" name="shift" value="<?= h($form['shift'] ?? '') ?>" placeholder="10am to 6pm"></label>
  <?php if (!$edit): ?>
    <label>Email <input type="email" name="email" value="<?= h($form['email'] ?? '') ?>" data-rule="required email"><?= field_error($errors, 'email') ?></label>
    <label>Role <select name="role"><option value="waiter">Waiter</option><option value="cashier" <?= ($form['role'] ?? '') === 'cashier' ? 'selected' : '' ?>>Cashier</option></select><?= field_error($errors, 'role') ?></label>
    <label>Password <input type="password" name="password" data-rule="required password"><?= field_error($errors, 'password') ?></label>
  <?php endif; ?>
  <button type="submit" class="small"><?= $edit ? 'Update' : 'Add' ?></button>
  <?php if ($edit): ?><a href="index.php?page=admin&amp;action=staff">Cancel</a><?php endif; ?>
</form>

<form method="GET" class="toolbar">
  <input type="hidden" name="page" value="admin"><input type="hidden" name="action" value="staff">
  <input type="search" name="keyword" value="<?= h($keyword) ?>" placeholder="Search staff..."> <button type="submit" class="small">Search</button>
</form>

<?php if ($staff): ?>
<table>
  <tr><th>Name</th><th>Role</th><th>Shift</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($staff as $s): ?>
    <tr><td><?= h($s['name']) ?><br><small><?= h($s['email']) ?></small></td><td><?= h(ucfirst($s['role'])) ?></td><td><?= h($s['shift']) ?></td>
      <td><span class="badge <?= badge_class($s['status']) ?>"><?= h(ucfirst($s['status'])) ?></span></td>
      <td>
        <a href="index.php?page=admin&amp;action=staff&amp;edit=<?= (int)$s['id'] ?>"><button type="button" class="small">Edit</button></a>
        <form method="POST" class="inline">
          <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
          <input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <input type="hidden" name="to" value="<?= $s['status'] === 'active' ? 'suspended' : 'active' ?>">
          <button type="submit" class="small secondary"><?= $s['status'] === 'active' ? 'Suspend' : 'Activate' ?></button>
        </form>
        <form method="POST" class="inline" onsubmit="return confirm('Delete this staff member?');">
          <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
          <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button type="submit" class="small danger">Delete</button>
        </form>
      </td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No staff found.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
