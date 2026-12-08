<?php
// includes/header.php
// Убедимся, что сессия запущена (если файл подключается отдельно)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учет товаров на складе</title>
    <!-- Подключаем простой CSS фреймворк для красоты (Pico.css) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <style>
        /* Немного кастомных стилей */
        .container { margin-top: 20px; }
        nav { background-color: #2c3e50; padding: 10px 20px; border-radius: 8px; margin-bottom: 20px; }
        nav ul { margin-bottom: 0; }
        nav a { color: white; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #3498db; }
        .user-info { float: right; color: #ecf0f1; margin-top: 5px; font-size: 14px; }
        .card { padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); background: white; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <ul>
                <li><strong><a href="/warehouse/index.php">🏠 Склад</a></strong></li>
                <li><a href="/warehouse/modules/products/index.php">📦 Товары</a></li>
                <li><a href="/warehouse/modules/categories/index.php">📑 Категории</a></li>
                <li><a href="/warehouse/modules/suppliers/index.php">🚚 Поставщики</a></li>
                <li><a href="/warehouse/modules/stock/index.php">🔄 Движения</a></li>
                <li><a href="/warehouse/modules/reservations/index.php">🔒 Резервы</a></li>
                <li><a href="/warehouse/modules/feedback/index.php">✉️ Сообщения</a></li>
                <li><a href="/warehouse/modules/users/index.php">👤 Пользователи</a></li>
            </ul>
            <div class="user-info">
                <?php if (isset($_SESSION['user_id'])): ?>
                    Привет, <b><?= htmlspecialchars($_SESSION['username']) ?></b> | 
                    <a href="/warehouse/logout.php">Выйти</a>
                <?php else: ?>
                    <a href="/warehouse/login.php">Войти</a>
                <?php endif; ?>
            </div>
        </nav>
        <main>