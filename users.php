<?php
require_once __DIR__ . '/includes/auth.php';
$user = require_login(array('admin'));

$notice = '';
$error = '';
$roles = array('student', 'lecturer', 'admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        if ($action === 'add') {
            $username = trim($_POST['username'] ?? '');
            $full = trim($_POST['full_name'] ?? '');
            $pass = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'student';
            if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
                $error = 'Username must be 3 to 30 letters, digits or underscores.';
            } elseif ($full === '' || mb_strlen($full) > 100) {
                $error = 'Enter the full name (up to 100 characters).';
            } elseif (strlen($pass) < 6) {
                $error = 'The password must be at least 6 characters.';
            } elseif (!in_array($role, $roles, true)) {
                $error = 'Choose a valid role.';
            } else {
                $chk = db()->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
                $chk->execute(array($username));
                if ((int)$chk->fetchColumn() > 0) {
                    $error = 'That username is already taken.';
                } else {
                    $ins = db()->prepare('INSERT INTO users (username, full_name, password_hash, role) VALUES (?, ?, ?, ?)');
                    $ins->execute(array($username, $full, password_hash($pass, PASSWORD_DEFAULT), $role));
                    $notice = 'Account created for ' . $username . '.';
                }
            }
        } elseif ($action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $full = trim($_POST['full_name'] ?? '');
            $role = $_POST['role'] ?? '';
            $pass = $_POST['password'] ?? '';
            if ($full === '' || !in_array($role, $roles, true)) {
                $error = 'Name and role are required.';
            } elseif ($id === $user['id'] && $role !== 'admin') {
                $error = 'You cannot remove your own administrator role.';
            } elseif ($pass !== '' && strlen($pass) < 6) {
                $error = 'A new password must be at least 6 characters.';
            } else {
                if ($pass !== '') {
                    $upd = db()->prepare('UPDATE users SET full_name = ?, role = ?, password_hash = ? WHERE id = ?');
                    $upd->execute(array($full, $role, password_hash($pass, PASSWORD_DEFAULT), $id));
                } else {
                    $upd = db()->prepare('UPDATE users SET full_name = ?, role = ? WHERE id = ?');
                    $upd->execute(array($full, $role, $id));
                }
                $notice = 'Account updated.';
            }
        }
    }
}
$all = db()->query('SELECT id, username, full_name, role, created_at FROM users ORDER BY id')->fetchAll();
$title = 'Manage users';
include __DIR__ . '/includes/header.php';
?>
<h1>Manage users</h1>
<?php if ($notice): ?><p class="notice"><?= e($notice) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>

<section class="card">
  <h2>Add an account</h2>
  <form method="post" class="grid">
    <?= csrf_field() ?><input type="hidden" name="action" value="add">
    <label>Username <input type="text" name="username" required></label>
    <label>Full name <input type="text" name="full_name" required></label>
    <label>Password <input type="password" name="password" required></label>
    <label>Role
      <select name="role"><?php foreach ($roles as $r) echo '<option value="' . e($r) . '">' . e(role_label($r)) . '</option>'; ?></select>
    </label>
    <button type="submit">Add account</button>
  </form>
</section>

<section class="card">
  <h2>Existing accounts</h2>
  <table>
    <tr><th>Username</th><th>Full name</th><th>Role</th><th>New password (optional)</th><th></th></tr>
    <?php foreach ($all as $a): ?>
    <tr>
      <td><?= e($a['username']) ?></td>
      <td><input type="text" name="full_name" form="f<?= (int)$a['id'] ?>" value="<?= e($a['full_name']) ?>"></td>
      <td><select name="role" form="f<?= (int)$a['id'] ?>"><?php foreach ($roles as $r) echo '<option value="' . e($r) . '"' . ($r === $a['role'] ? ' selected' : '') . '>' . e(role_label($r)) . '</option>'; ?></select></td>
      <td><input type="password" name="password" form="f<?= (int)$a['id'] ?>" placeholder="leave blank to keep"></td>
      <td>
        <form method="post" id="f<?= (int)$a['id'] ?>">
          <?= csrf_field() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button type="submit">Save</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
