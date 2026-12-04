<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/translator.php';
$user = require_login();

$type = 'number';
$input = '';
$error = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $type = (isset($_POST['type']) && $_POST['type'] === 'money') ? 'money' : 'number';
        $input = trim(isset($_POST['value']) ? $_POST['value'] : '');
        $p = YorubaTranslator::parseInput($input, $type);
        if (!$p['ok']) {
            $error = $p['error'];          // wrong input is explained and never saved
        } else {
            $r = ($type === 'money') ? YorubaTranslator::translateMoney($p['value']) : YorubaTranslator::translateNumber($p['value']);
            $stmt = db()->prepare('INSERT INTO translations (user_id, type, input_value, output_text, rules_used) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute(array($user['id'], $type, mb_substr($input, 0, 40), $r['words'], implode(', ', $r['rules'])));
            $r['id'] = (int)db()->lastInsertId();
            $r['value'] = $p['value'];
            // look up the titles of the rules that were used
            $ph = implode(',', array_fill(0, count($r['rules']), '?'));
            $q = db()->prepare("SELECT rule_code, title, description FROM rules WHERE rule_code IN ($ph) ORDER BY id");
            $q->execute($r['rules']);
            $r['rule_rows'] = $q->fetchAll();
            $result = $r;
        }
    }
}

$recent = db()->prepare('SELECT id, type, input_value, output_text, created_at FROM translations WHERE user_id = ? ORDER BY id DESC LIMIT 5');
$recent->execute(array($user['id']));
$recent = $recent->fetchAll();

$title = 'Translate';
include __DIR__ . '/includes/header.php';
?>
<h1>Translate a number or an amount</h1>
<section class="card">
  <form method="post" id="translate-form" novalidate>
    <?= csrf_field() ?>
    <div class="radios">
      <label><input type="radio" name="type" value="number" <?= $type === 'number' ? 'checked' : '' ?>> Number</label>
      <label><input type="radio" name="type" value="money" <?= $type === 'money' ? 'checked' : '' ?>> Money (naira)</label>
    </div>
    <label for="value">Enter a whole number from <?= YorubaTranslator::MIN ?> to <?= YorubaTranslator::MAX ?></label>
    <input type="text" id="value" name="value" value="<?= e($input) ?>" placeholder="for example 74 or ₦25" inputmode="text" autocomplete="off" autofocus>
    <p class="alert" id="client-error" <?= $error ? '' : 'hidden' ?>><?= e($error) ?></p>
    <button type="submit">Translate</button>
  </form>
</section>

<?php if ($result): ?>
<section class="card result">
  <div class="label"><?= $type === 'money' ? 'Amount' : 'Number' ?>: <strong><?= $type === 'money' ? '₦' : '' ?><?= (int)$result['value'] ?></strong></div>
  <div class="yoruba"><?= e($result['words']) ?></div>
  <h2>Rules used</h2>
  <ul class="rule-list">
    <?php foreach ($result['rule_rows'] as $rr): ?>
      <li><strong><?= e($rr['rule_code']) ?></strong> · <?= e($rr['title']) ?></li>
    <?php endforeach; ?>
  </ul>
  <?php if ($result['steps']): ?>
    <h2>Working</h2>
    <ul class="rule-list"><?php foreach ($result['steps'] as $s) echo '<li>' . e($s) . '</li>'; ?></ul>
  <?php endif; ?>
  <p class="no-print"><a class="btn" href="sheet.php?id=<?= $result['id'] ?>" target="_blank">Open printable sheet</a></p>
</section>
<?php endif; ?>

<section class="card">
  <h2>Your last translations</h2>
  <?php if (!$recent): ?><p class="muted">Nothing yet.</p><?php else: ?>
  <table>
    <tr><th>Date</th><th>Type</th><th>Input</th><th>Yorùbá</th></tr>
    <?php foreach ($recent as $row): ?>
      <tr><td><?= e($row['created_at']) ?></td><td><?= e($row['type']) ?></td><td><?= e($row['input_value']) ?></td><td><?= e($row['output_text']) ?></td></tr>
    <?php endforeach; ?>
  </table>
  <?php endif; ?>
</section>
<script src="assets/app.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
