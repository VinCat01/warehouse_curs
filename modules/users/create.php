<?php
// modules/users/create.php
require '../../includes/auth.php';
require '../../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Заполните все поля!';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль должен быть не менее 4 символов.';
    } else {
        // Проверяем, нет ли уже такого логина
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином уже существует!';
        } else {
            // Хешируем пароль (ВАЖНО: никогда не храните пароли в открытом виде!)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            $insert = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'admin')");
            $insert->execute([$username, $hash]);
            
            header("Location: index.php");
            exit;
        }
    }
}
require '../../includes/header.php';
?>
<h1>Добавление пользователя</h1>
<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $error ?></div>
<?php endif; ?>

<form method="POST" style="max-width: 500px;">
    <label>Логин *
        <input type="text" name="username" required autofocus>
    </label>
    <label>Пароль *
        <input type="password" name="password" required>
    </label>
    <button type="submit">Создать</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>
<?php require '../../includes/footer.php'; ?>