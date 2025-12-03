<?php
// logout.php
session_start();

// hapus semua session user
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// redirect ke beranda (index.php)
header('Location: index.php');
exit;
