<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();
$rules = db()->query('SELECT rule_code, title, description, english_example FROM rules ORDER BY id')->fetchAll();
$title = 'Rules';
include __DIR__ . '/includes/header.php';
?>
<h1>Translation rules</h1>
<p class="muted">This list is read-only. Each translation on the Translate page names the rules it used, so you can check an answer by hand.</p>
<section class="card">
  <table>
    <tr><th>Code</th><th>Rule</th><th>What it does</th><th>Example</th></tr>
    <?php foreach ($rules as $r): ?>
      <tr><td><strong><?= e($r['rule_code']) ?></strong></td><td><?= e($r['title']) ?></td><td><?= e($r['description']) ?></td><td><?= e($r['english_example']) ?></td></tr>
    <?php endforeach; ?>
  </table>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
