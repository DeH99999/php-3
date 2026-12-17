<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bg_color = $_POST['bg_color'] ?? '#ffffff';
    $font_color = $_POST['font_color'] ?? '#000000';

    $stmt = $pdo->prepare("UPDATE users SET bg_color = ?, font_color = ? WHERE id = ?");
    $stmt->execute([$bg_color, $font_color, $user['id']]);

    $expire = time() + 86400 * 30;
    setcookie('bg_color', $bg_color, $expire, '/');
    setcookie('font_color', $font_color, $expire, '/');

    header('Location: index.php');
    exit;
}

$bg = $_COOKIE['bg_color'] ?? $user['bg_color'];
$font = $_COOKIE['font_color'] ?? $user['font_color'];
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Настройки</title></head>
<body style="background-color: <?= htmlspecialchars($bg) ?>; color: <?= htmlspecialchars($font) ?>;">
<h2>Настройки</h2>
<form method="post">
    <p>Цвет фона: <input type="color" name="bg_color" value="<?= htmlspecialchars($user['bg_color']) ?>"></p>
    <p>Цвет шрифта: <input type="color" name="font_color" value="<?= htmlspecialchars($user['font_color']) ?>"></p>
    <button type="submit">Сохранить</button>
</form>
<p><a href="index.php" style="color: inherit">Назад</a></p>
</body>
</html>