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
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином уже существует!';
        } else {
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

<div class="page-header">
    <h2>Добавление пользователя</h2>
</div>

<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <?= $error ?>
    </div>
<?php endif; ?>

<article class="card" style="max-width: 600px; margin: 0 auto;">
    <form method="POST">
        <label>Логин *
            <input type="text" name="username" required autofocus placeholder="Например: admin2">
        </label>
        
        <label>Пароль *
            <input type="password" name="password" required placeholder="Минимум 4 символа">
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Создать аккаунт</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>