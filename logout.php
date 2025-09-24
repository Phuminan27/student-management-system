<?php
session_name('STUMANSESS');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// unset all session vars
$_SESSION = array();

if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

session_destroy();

// know BASE address redirect
$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$app = rtrim(str_replace('\\', '/', realpath(__DIR__)), '/');
$BASE = str_replace($doc, '', $app);

header('Location: ' . $BASE . '/login_secure.php');
exit;
