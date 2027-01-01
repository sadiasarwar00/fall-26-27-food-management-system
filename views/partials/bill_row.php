<?php
// One row of the bill list.
// Used by the page and by ajax/collect_payment.php.
function bill_row_html($b) {
    ob_start();
    ?>
    <tr id="bill-<?= (int)$b['id'] ?>"><td>#<?= (int)$b['id'] ?></td><td><?= h($b['customer']) ?></td><td><?= (int)$b['table_no'] ?></td><td><?= money($b['amount']) ?></td>
      <td>
        <?php if ($b['status'] === 'pending'): ?>
          <select id="m<?= (int)$b['id'] ?>">
            <?php foreach (['cash' => 'Cash', 'card' => 'Card', 'mobile_banking' => 'Mobile banking'] as $v => $l): ?>
              <option value="<?= $v ?>" <?= $b['method'] === $v ? 'selected' : '' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        <?php else: ?><?= h(str_replace('_', ' ', $b['method'])) ?><?php endif; ?>
      </td>
      <td><span class="badge <?= badge_class($b['status']) ?>"><?= h(ucfirst($b['status'])) ?></span></td>
      <td><?php if ($b['status'] === 'pending'): ?>
        <button class="small" data-ajax-post="ajax/collect_payment.php" data-id="<?= (int)$b['id'] ?>" data-method="#m<?= (int)$b['id'] ?>">Collect</button>
      <?php else: ?>Done<?php endif; ?></td></tr>
<?php
    return ob_get_clean();
}
