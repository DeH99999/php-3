<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user_id']) && !empty($_COOKIE['remember_token'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = ?");
    $stmt->execute([$_COOKIE['remember_token']]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $expire = time() + 86400 * 30;
        setcookie('bg_color', $user['bg_color'], $expire, '/');
        setcookie('font_color', $user['font_color'], $expire, '/');
    }
}

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$bg = $_COOKIE['bg_color'] ?? $user['bg_color'];
$font = $_COOKIE['font_color'] ?? $user['font_color'];
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Главная</title></head>
<body style="background-color: <?= htmlspecialchars($bg) ?>; color: <?= htmlspecialchars($font) ?>;">
<h2>Добро пожаловать, <?= htmlspecialchars($user['login']) ?>!</h2>
<p>Фон: <?= htmlspecialchars($bg) ?>, цвет шрифта: <?= htmlspecialchars($font) ?>.</p>
<p><a href="settings.php" style="color: inherit">Настройки</a></p>
<p><a href="logout.php" style="color: inherit">Выйти</a></p>
</body>
</html>