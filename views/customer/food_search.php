<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Food Search</h1>
<p class="sub">Find your favourite food and order it.</p>

<form method="GET" class="toolbar">
  <input type="hidden" name="page" value="customer">
  <input type="hidden" name="action" value="food_search">
  <input type="text" name="keyword" id="keyword" value="<?= h($keyword) ?>" placeholder="Search food name..." data-ajax-search="ajax/search_food.php" data-target="#foodBody" data-category="#category">
  <select name="category" id="category">
    <option value="">All Categories</option>
    <?php foreach ($categories as $c): ?><option <?= $category === $c ? 'selected' : '' ?>><?= h($c) ?></option><?php endforeach; ?>
  </select>
  <button type="submit" class="small">Search Food</button>
</form>

<h2>Available Foods</h2>
<table>
  <thead><tr><th>Dish</th><th>Category</th><th>Price</th><th>Prep time</th><th>Status</th><th>Order</th></tr></thead>
  <tbody id="foodBody"><?= food_rows_html($foods, $tables) ?></tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
