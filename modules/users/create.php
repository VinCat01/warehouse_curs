<?php
// modules/users/create.php
require '../../includes/auth.php';
require '../../config/db.php';

// Только админ может создавать пользователей
requireRole(['admin']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'storekeeper';

    // Проверяем, что выбранная роль существует в системе (защита от подмены)
    $allowed_roles = ['admin', 'storekeeper', 'manager'];

    if (empty($username) || empty($password)) {
        $error = 'Заполните все поля!';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль должен быть не менее 4 символов.';
    } elseif (!in_array($role, $allowed_roles)) {
        $error = 'Недопустимая роль.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином уже существует!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Передаем роль в запрос
            $insert = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
            $insert->execute([$username, $hash, $role]);
            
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
            <input type="text" name="username" required autofocus placeholder="Например: ivanov">
        </label>
        
        <label>Пароль *
            <input type="password" name="password" required placeholder="Минимум 4 символа">
        </label>

        <label>Роль в системе *
            <select name="role" required>
                <option value="storekeeper">Кладовщик (только приход/расход)</option>
                <option value="manager">Менеджер (резервы и отгрузки)</option>
                <option value="admin">Администратор (полный доступ)</option>
            </select>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Создать аккаунт</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>