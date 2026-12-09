<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru" data-theme="light"> <!-- Жестко фиксируем светлую тему -->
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
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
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
        .login-card h2 { color: #1e293b !important; margin-bottom: 0.5rem; font-weight: 700; }
        .login-card p { color: #64748b !important; margin-bottom: 2rem; font-size: 0.9rem; }
        
        /* ЖЕСТКО ФИКСИМ ЦВЕТА ПОЛЕЙ ВВОДА */
        .login-card label {
            color: #475569 !important;
            font-weight: 500 !important;
        }
        .login-card input {
            background-color: #f8fafc !important;
            color: #0f172a !important; /* Темный текст */
            border: 1px solid #cbd5e1 !important;
            margin-bottom: 1rem;
            padding: 0.75rem !important;
        }
        .login-card input:focus {
            border-color: #2563eb !important;
            background-color: #ffffff !important;
        }
        .login-card button {
            background: #2563eb !important; /* Принудительно синяя */
            color: white !important;
            width: 100%;
            margin-top: 1rem;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.75rem;
            border: none;
        }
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

        <!-- ТОЧКА ВХОДА ДЛЯ ГОСТЕЙ -->
        <div style="margin-top: 2rem; border-top: 1px solid #e2e8f0; padding-top: 1rem;">
            <a href="feedback.php" style="font-size: 0.9rem; color: #64748b; text-decoration: none;">
                ✉️ Связаться с администратором
            </a>
        </div>
    </div>
</body>
</html>