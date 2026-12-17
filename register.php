<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $bg_color = $_POST['bg_color'] ?? '#ffffff';
    $font_color = $_POST['font_color'] ?? '#000000';

    if ($login === '' || $password === '') {
        $error = 'Заполните логин и пароль';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $error = 'Пользователь уже существует';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (login, password_hash, bg_color, font_color) VALUES (?, ?, ?, ?)");
            $stmt->execute([$login, $hash, $bg_color, $font_color]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Регистрация</title></head>
<body>
<h2>Регистрация</h2>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
    <p>Логин: <input type="text" name="login" required></p>
    <p>Пароль: <input type="password" name="password" required></p>
    <p>Цвет фона: <input type="color" name="bg_color" value="#ffffff"></p>
    <p>Цвет шрифта: <input type="color" name="font_color" value="#000000"></p>
    <button type="submit">Зарегистрироваться</button>
</form>
<p><a href="login.php">Войти</a></p>
</body>
</html>