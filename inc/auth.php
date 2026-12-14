<?php
session_start();
require_once __DIR__ . '/db.php';

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /cafe-management/');
        exit;
    }
}

function require_role($roles = []) {
    require_login();
    $u = current_user();
    if (!$u || !in_array($u['role'], (array)$roles)) {
        echo "Access denied.";
        exit;
    }
}

// Simple login handler used by index.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare("SELECT id,username,password,role FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        // Demo: passwords are stored plain text in db.sql; for production use password_hash() and password_verify()
        if ($password === $row['password']) {
            $_SESSION['user'] = ['id'=>$row['id'],'username'=>$row['username'],'role'=>$row['role']];
            // redirect based on role
            if ($row['role'] === 'admin') {
                header('Location: /cafe-management/admin/dashboard.php');
            } else {
                header('Location: /cafe-management/kasir/dashboard.php');
            }
            exit;
        }
    }
    $login_error = "Invalid username or password";
}
