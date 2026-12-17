<?php
require __DIR__ . '/db.php';
session_start();

if (!empty($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

session_unset();
session_destroy();

setcookie('remember_token', '', time() - 3600, '/');
setcookie('bg_color', '', time() - 3600, '/');
setcookie('font_color', '', time() - 3600, '/');

header('Location: login.php');
exit;