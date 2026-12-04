<?php
// Run this once in the browser after importing sql/schema.sql. It creates three starter accounts.
// Delete this file when you are done.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$count = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$messages = array();
if ($count === 0) {
    $accounts = array(
        array('admin', 'System Administrator', 'Admin@123', 'admin'),
        array('lecturer1', 'Demo Lecturer', 'Lecturer@123', 'lecturer'),
        array('student1', 'Demo Student', 'Student@123', 'student'),
    );
    $stmt = db()->prepare('INSERT INTO users (username, full_name, password_hash, role) VALUES (?, ?, ?, ?)');
    foreach ($accounts as $a) {
        $stmt->execute(array($a[0], $a[1], password_hash($a[2], PASSWORD_DEFAULT), $a[3]));
        $messages[] = $a[0] . ' / ' . $a[2] . ' (' . $a[3] . ')';
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Setup</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container"><section class="card narrow">
<h1>Setup</h1>
<?php if ($messages): ?>
  <p>Starter accounts created:</p>
  <ul><?php foreach ($messages as $m) echo '<li>' . e($m) . '</li>'; ?></ul>
  <p>Change these passwords from the Manage users page, then delete setup.php.</p>
<?php else: ?>
  <p>Accounts already exist, so nothing was changed. Delete setup.php.</p>
<?php endif; ?>
<p><a href="login.php">Go to sign in</a></p>
</section></main></body></html>
