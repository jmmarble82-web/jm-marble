<?php
/**
 * Authentication helper for JM Marble Admin
 */

session_start();

require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}

function requireLoginAPI() {
    if (!isLoggedIn()) {
        header('Content-Type: application/json');
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

function loginAdmin($email, $password) {
    $db = getDB();

    $stmt = $db->prepare("SELECT value FROM settings WHERE key = 'admin_email'");
    $result = $stmt->execute()->fetchArray();
    $adminEmail = $result ? $result['value'] : '';

    $stmt = $db->prepare("SELECT value FROM settings WHERE key = 'admin_password'");
    $result = $stmt->execute()->fetchArray();
    $adminPasswordHash = $result ? $result['value'] : '';

    $db->close();

    if ($email === $adminEmail && password_verify($password, $adminPasswordHash)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $email;
        return true;
    }

    return false;
}

function logoutAdmin() {
    session_destroy();
    header('Location: /admin/login.php');
    exit;
}
