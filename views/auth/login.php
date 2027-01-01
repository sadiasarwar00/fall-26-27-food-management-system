<?php $bare = true; require_once __DIR__ . '/../includes/header.php'; ?>

<div class="auth">
  <form method="POST" data-validate novalidate>
    <h1>Login</h1>
    <p class="sub">Khabar Ghor restaurant system</p>

    <?php if (isset($errors['form'])): ?>
      <div class="alert alert-error"><?= h($errors['form']) ?></div>
    <?php endif; ?>

    <input type="hidden" name="csrf_token" value="<?= h(generate_csrf_token()) ?>">

    <label>I am a</label>
    <select name="role">
      <?php foreach (['customer', 'waiter', 'cashier', 'admin'] as $r): ?>
        <option value="<?= $r ?>" <?= $old_role === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
      <?php endforeach; ?>
    </select><?= field_error($errors, 'role') ?>

    <label>Email</label>
    <input type="email" name="email" value="<?= h($old_email) ?>" data-rule="required email"><?= field_error($errors, 'email') ?>

    <label>Password</label>
    <input type="password" name="password" data-rule="required"><?= field_error($errors, 'password') ?>

    <label><input type="checkbox" name="remember" value="1" style="width:auto" <?= $remember ? 'checked' : '' ?>> Remember my email</label>

    <button type="submit">Log in</button>
    <p class="note">New here? <a href="index.php?page=signup">Create an account</a> | <a href="index.php">Home</a></p>
    <p class="note">Admin accounts are created by the restaurant owner. There is no sign up for admin.</p>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
