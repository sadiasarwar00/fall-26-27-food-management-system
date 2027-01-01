<?php
$bare = $bare ?? false;                                   // login, signup and home pages have no sidebar
$sidebar = !$bare && !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if (!empty($meta_description)): ?><meta name="description" content="<?= h($meta_description) ?>"><?php endif; ?>
<title><?= h($page_title ?? 'Khabar Ghor') ?> | Khabar Ghor</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if ($sidebar): ?>
<div class="layout">
<?php require __DIR__ . '/navbar.php'; ?>
<main class="content">
<?php endif; ?>
<?php $flash_success = get_flash('success'); $flash_error = get_flash('error'); ?>
<?php if ($flash_success): ?><div class="alert alert-success"><?= h($flash_success) ?></div><?php endif; ?>
<?php if ($flash_error): ?><div class="alert alert-error"><?= h($flash_error) ?></div><?php endif; ?>
