<?php
$u = current_user();
$page = basename($_SERVER['SCRIPT_NAME']);
function nav_link($file, $label, $page)
{
    $class = ($file === $page) ? ' class="active"' : '';
    return '<a href="' . $file . '"' . $class . '>' . e($label) . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(isset($title) ? $title . ' | ' : '') . e(APP_NAME) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar no-print">
  <div class="brand"><?= e(APP_NAME) ?></div>
  <?php if ($u): ?>
  <nav>
    <?= nav_link('translate.php', 'Translate', $page) ?>
    <?= nav_link('history.php', 'History', $page) ?>
    <?= nav_link('rules.php', 'Rules', $page) ?>
    <?php if (is_staff($u)) echo nav_link('report.php', 'Usage report', $page); ?>
    <?php if ($u['role'] === 'admin') echo nav_link('users.php', 'Manage users', $page); ?>
  </nav>
  <div class="who"><?= e($u['full_name']) ?> (<?= e(role_label($u['role'])) ?>) · <a href="logout.php">Sign out</a></div>
  <?php endif; ?>
</header>
<main class="container">
