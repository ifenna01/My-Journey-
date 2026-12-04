<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login();
$staff = is_staff($user);

$typeFilter = isset($_GET['type']) ? $_GET['type'] : '';
$userFilter = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

$sql = 'SELECT t.id, t.type, t.input_value, t.output_text, t.rules_used, t.created_at, u.full_name, u.username
        FROM translations t JOIN users u ON u.id = t.user_id WHERE 1=1';
$params = array();
if (!$staff) {                       // students see only their own history
    $sql .= ' AND t.user_id = ?';
    $params[] = $user['id'];
} elseif ($userFilter > 0) {
    $sql .= ' AND t.user_id = ?';
    $params[] = $userFilter;
}
if ($typeFilter === 'number' || $typeFilter === 'money') {
    $sql .= ' AND t.type = ?';
    $params[] = $typeFilter;
}
$sql .= ' ORDER BY t.id DESC LIMIT 200';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$users = $staff ? db()->query('SELECT id, full_name, username FROM users ORDER BY full_name')->fetchAll() : array();

$title = 'History';
include __DIR__ . '/includes/header.php';
?>
<h1><?= $staff ? 'All translations' : 'My translation history' ?></h1>
<?php if ($staff): ?>
<section class="card">
  <form method="get" class="filters">
    <label>User
      <select name="user_id">
        <option value="0">All users</option>
        <?php foreach ($users as $x): ?>
          <option value="<?= (int)$x['id'] ?>" <?= $userFilter === (int)$x['id'] ? 'selected' : '' ?>><?= e($x['full_name']) ?> (<?= e($x['username']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Type
      <select name="type">
        <option value="">Number and money</option>
        <option value="number" <?= $typeFilter === 'number' ? 'selected' : '' ?>>Number</option>
        <option value="money" <?= $typeFilter === 'money' ? 'selected' : '' ?>>Money</option>
      </select>
    </label>
    <button type="submit">Filter</button>
  </form>
</section>
<?php endif; ?>
<section class="card">
  <?php if (!$rows): ?><p class="muted">No translations found.</p><?php else: ?>
  <table>
    <tr><th>Date</th><?php if ($staff) echo '<th>User</th>'; ?><th>Type</th><th>Input</th><th>Yorùbá</th><th>Rules</th><th class="no-print"></th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['created_at']) ?></td>
        <?php if ($staff): ?><td><?= e($r['full_name']) ?></td><?php endif; ?>
        <td><?= e($r['type']) ?></td>
        <td><?= e($r['input_value']) ?></td>
        <td><?= e($r['output_text']) ?></td>
        <td><?= e($r['rules_used']) ?></td>
        <td class="no-print"><a href="sheet.php?id=<?= (int)$r['id'] ?>" target="_blank">Print</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p class="muted">Showing the latest <?= count($rows) ?> record(s).</p>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
