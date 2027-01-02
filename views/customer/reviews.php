<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Customer Reviews</h1>
<p class="sub">Share your experience with Khabar Ghor.</p>

<h2><?= $edit ? 'Edit your review' : 'Write a Review' ?></h2>
<form method="POST" data-validate novalidate>
  <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <label>Rating
    <select name="rating">
      <?php foreach ([5, 4, 3, 2, 1] as $n): ?><option <?= (int)($form['rating'] ?? 5) === $n ? 'selected' : '' ?>><?= $n ?></option><?php endforeach; ?>
    </select><?= field_error($errors, 'rating') ?>
  </label>
  <label>Your review <input type="text" name="comment" size="40" value="<?= h($form['comment'] ?? '') ?>" data-rule="required" data-min="5"><?= field_error($errors, 'comment') ?></label>
  <button type="submit" class="small"><?= $edit ? 'Update' : 'Submit' ?></button>
  <?php if ($edit): ?><a href="index.php?page=customer&amp;action=reviews">Cancel</a><?php endif; ?>
</form>

<h2>Customer Feedback</h2>
<form method="GET" class="toolbar">
  <input type="hidden" name="page" value="customer"><input type="hidden" name="action" value="reviews">
  <input type="search" name="keyword" value="<?= h($keyword) ?>" placeholder="Search reviews..."> <button type="submit" class="small">Search</button>
</form>
<?php if ($reviews): ?>
<table>
  <tr><th>Customer</th><th>Rating</th><th>Review</th><th>Actions</th></tr>
  <?php foreach ($reviews as $r): ?>
    <tr><td><?= h($r['name']) ?></td><td><?= (int)$r['rating'] ?>/5</td><td><?= h($r['comment']) ?></td>
      <td>
        <?php if ((int)$r['customer_id'] === (int)$_SESSION['user_id']): ?>
          <a href="index.php?page=customer&amp;action=reviews&amp;edit=<?= (int)$r['id'] ?>"><button type="button" class="small">Edit</button></a>
          <form method="POST" class="inline" onsubmit="return confirm('Delete this review?');">
            <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">
            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button type="submit" class="small danger">Delete</button>
          </form>
        <?php endif; ?>
      </td></tr>
  <?php endforeach; ?>
</table>
<?php else: ?><p class="sub">No reviews found.</p><?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
