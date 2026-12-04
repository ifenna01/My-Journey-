<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user()
{
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

/** Send the visitor to the login page unless they are signed in with an allowed role. Admins may open anything. */
function require_login($roles = array())
{
    $u = current_user();
    if (!$u) {
        redirect('login.php');
    }
    if (count($roles) > 0 && $u['role'] !== 'admin' && !in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('You do not have access to this page.');
    }
    return $u;
}

function is_staff($u)
{
    return in_array($u['role'], array('lecturer', 'admin'), true);
}
