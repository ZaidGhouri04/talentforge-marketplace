<?php
// =============================================================================
// pages/logout.php — Destroy session and redirect
// =============================================================================
require_once __DIR__ . '/../includes/db.php';
startSession();

// Wipe all session data
$_SESSION = [];

// Delete the session cookie from the browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,
        $p['path'], $p['domain'],
        $p['secure'], $p['httponly']
    );
}

session_destroy();

header('Location: ' . BASE_URL . '/pages/login.php');
exit;
