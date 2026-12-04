<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = db()->prepare('SELECT t.*, u.full_name FROM translations t JOIN users u ON u.id = t.user_id WHERE t.id = ?');
$stmt->execute(array($id));
$t = $stmt->fetch();
if (!$t || ((int)$t['user_id'] !== $user['id'] && !is_staff($user))) {
    http_response_code(404);
    exit('Translation not found.');
}
$codes = array_filter(array_map('trim', explode(',', $t['rules_used'])));
$rules = array();
if ($codes) {
    $ph = implode(',', array_fill(0, count($codes), '?'));
    $q = db()->prepare("SELECT rule_code, title, description, english_example FROM rules WHERE rule_code IN ($ph) ORDER BY id");
    $q->execute(array_values($codes));
    $rules = $q->fetchAll();
}
$title = 'Printable sheet';
include __DIR__ . '/includes/header.php';
?>
<section class="card sheet">
  <h1>Translation sheet</h1>
  <table class="plain">
    <tr><th>Translation no.</th><td><?= (int)$t['id'] ?></td></tr>
    <tr><th>Translated by</th><td><?= e($t['full_name']) ?></td></tr>
    <tr><th>Date</th><td><?= e($t['created_at']) ?></td></tr>
    <tr><th>Type</th><td><?= e($t['type'] === 'money' ? 'Naira amount' : 'Number') ?></td></tr>
    <tr><th>English input</th><td><?= e($t['input_value']) ?></td></tr>
    <tr><th>Yorùbá</th><td class="yoruba"><?= e($t['output_text']) ?></td></tr>
  </table>
  <h2>Rules used</h2>
  <table>
    <tr><th>Code</th><th>Rule</th><th>What it does</th><th>Example</th></tr>
    <?php foreach ($rules as $r): ?>
      <tr><td><?= e($r['rule_code']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['description']) ?></td><td><?= e($r['english_example']) ?></td></tr>
    <?php endforeach; ?>
  </table>
  <p class="no-print"><button onclick="window.print()">Print this sheet</button></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
