<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Offers &amp; Combos</h1>
<p class="sub">Enjoy special discounts and food combos.</p>

<?php foreach (['offer' => 'Special Offers', 'combo' => 'Combo Packages'] as $kind => $title): ?>
  <h2><?= $title ?></h2>
  <div class="grid">
    <?php foreach ($offers as $o): if ($o['kind'] !== $kind) continue; ?>
      <div class="card"><h3><?= h($o['title']) ?></h3><p><?= h($o['description']) ?></p></div>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
