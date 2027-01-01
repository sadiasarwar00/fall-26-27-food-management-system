<?php $bare = true; require_once __DIR__ . '/../includes/header.php'; ?>

<div class="auth">
  <form method="POST" data-validate novalidate>
    <h1>Create account</h1>
    <p class="sub">Admin accounts cannot be created here.</p>

    <?php if (isset($errors['form'])): ?>
      <div class="alert alert-error"><?= h($errors['form']) ?></div>
    <?php endif; ?>

    <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">

    <label>Full name</label>
    <input type="text" name="name" value="<?= h($old['name']) ?>" data-rule="required" data-min="3"><?= field_error($errors, 'name') ?>

    <label>Email</label>
    <input type="email" name="email" value="<?= h($old['email']) ?>" data-rule="required email"><?= field_error($errors, 'email') ?>

    <label>Phone</label>
    <input type="tel" name="phone" value="<?= h($old['phone']) ?>" placeholder="01XXXXXXXXX" data-rule="required phone"><?= field_error($errors, 'phone') ?>

    <label>I am a</label>
    <select name="role">
      <?php foreach (['customer', 'waiter', 'cashier'] as $r): ?>
        <option value="<?= $r ?>" <?= $old['role'] === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
      <?php endforeach; ?>
    </select><?= field_error($errors, 'role') ?>

    <label>Password</label>
    <input type="password" name="password" data-rule="required password"><?= field_error($errors, 'password') ?>

    <button type="submit">Sign up</button>
    <p class="note">Already have an account? <a href="index.php?page=login">Login</a> | <a href="index.php">Home</a></p>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
