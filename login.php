<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в систему | WarehousePro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <link rel="stylesheet" href="/warehouse/assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-card h2 { color: #1e293b; margin-bottom: 0.5rem; font-weight: 700; }
        .login-card p { color: #64748b; margin-bottom: 2rem; font-size: 0.9rem; }
        .login-card input { background: #f8fafc; margin-bottom: 1rem; }
        .login-card button { background: #2563eb; width: 100%; margin-top: 1rem; font-weight: 600; font-size: 1rem; padding: 0.75rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="font-size: 3rem; margin-bottom: 1rem;">📦</div>
        <h2>Добро пожаловать</h2>
        <p>Введите данные для доступа к складу</p>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="badge badge-danger" style="display: block; margin-bottom: 1rem; padding: 0.75rem;">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST" style="text-align: left;">
            <label>Логин
                <input type="text" name="username" placeholder="admin" required>
            </label>
            <label>Пароль
                <input type="password" name="password" placeholder="••••••••" required>
            </label>
            <button type="submit">Войти в систему</button>
        </form>
    </div>
</body>
</html>