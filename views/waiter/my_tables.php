<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>My Tables</h1>
<p class="sub">Change a table's status and it is saved right away.</p>

<div class="grid">
  <?php foreach ($tables as $t): ?>
    <div class="card">
      <h3>Table <?= (int)$t['table_no'] ?></h3>
      <p><?= (int)$t['seats'] ?> seats</p>
      <select data-ajax-change="ajax/update_table_status.php" data-id="<?= (int)$t['id'] ?>">
        <?php foreach (['free' => 'Free', 'occupied' => 'Occupied', 'reserved' => 'Reserved', 'needs_bill' => 'Needs bill'] as $v => $label): ?>
          <option value="<?= $v ?>" <?= $t['status'] === $v ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
