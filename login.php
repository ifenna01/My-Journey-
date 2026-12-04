<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user()) redirect('translate.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $username = trim(isset($_POST['username']) ? $_POST['username'] : '');
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $stmt = db()->prepare('SELECT id, username, full_name, password_hash, role FROM users WHERE username = ?');
        $stmt->execute(array($username));
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = array(
                'id' => (int)$row['id'],
                'username' => $row['username'],
                'full_name' => $row['full_name'],
                'role' => $row['role'],
            );
            redirect('translate.php');
        }
        $error = 'Wrong username or password.';
    }
}
$title = 'Sign in';
include __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
  <h1>Sign in</h1>
  <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autofocus>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">Sign in</button>
  </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
