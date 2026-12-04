<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login(array('lecturer'));

$total = (int)db()->query('SELECT COUNT(*) FROM translations')->fetchColumn();
$byType = db()->query('SELECT type, COUNT(*) AS n FROM translations GROUP BY type ORDER BY type')->fetchAll();
$byUser = db()->query(
    'SELECT u.full_name, u.username, u.role, COUNT(t.id) AS n, MAX(t.created_at) AS last_used
     FROM users u LEFT JOIN translations t ON t.user_id = u.id
     GROUP BY u.id, u.full_name, u.username, u.role ORDER BY n DESC, u.full_name'
)->fetchAll();
$title = 'Usage report';
include __DIR__ . '/includes/header.php';
?>
<h1>Usage report</h1>
<section class="card">
  <p>Total translations saved: <strong><?= $total ?></strong></p>
  <h2>By type</h2>
  <table><tr><th>Type</th><th>Translations</th></tr>
    <?php foreach ($byType as $r): ?><tr><td><?= e($r['type']) ?></td><td><?= (int)$r['n'] ?></td></tr><?php endforeach; ?>
    <?php if (!$byType): ?><tr><td colspan="2" class="muted">No translations yet.</td></tr><?php endif; ?>
  </table>
  <h2>By user</h2>
  <table><tr><th>Name</th><th>Username</th><th>Role</th><th>Translations</th><th>Last used</th></tr>
    <?php foreach ($byUser as $r): ?>
      <tr><td><?= e($r['full_name']) ?></td><td><?= e($r['username']) ?></td><td><?= e(role_label($r['role'])) ?></td><td><?= (int)$r['n'] ?></td><td><?= e($r['last_used'] ?: '-') ?></td></tr>
    <?php endforeach; ?>
  </table>
  <p class="no-print"><button onclick="window.print()">Print report</button></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
