<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учет товаров на складе</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">
    <link rel="stylesheet" href="/warehouse/assets/css/style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="brand-logo">
            <a href="/warehouse/index.php">📦 WarehousePro</a>
        </div>
        
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                
                <!-- ТОВАРЫ ВИДЯТ ВСЕ -->
                <a href="/warehouse/modules/products/index.php">Товары</a>

                <!-- КАТЕГОРИИ И ПОСТАВЩИКИ (Админ и Кладовщик) -->
                <?php if (in_array($_SESSION['role'], ['admin', 'storekeeper'])): ?>
                    <a href="/warehouse/modules/categories/index.php">Категории</a>
                    <a href="/warehouse/modules/suppliers/index.php">Поставщики</a>
                <?php endif; ?>

                <!-- ДВИЖЕНИЯ ВИДЯТ ВСЕ (Кладовщик делает приемку/отгрузку, Менеджер оформляет отгрузку) -->
                <a href="/warehouse/modules/stock/index.php">Движения</a>

                <!-- РЕЗЕРВЫ (Админ и Менеджер) -->
                <?php if (in_array($_SESSION['role'], ['admin', 'manager'])): ?>
                    <a href="/warehouse/modules/reservations/index.php">Резервы</a>
                <?php endif; ?>

                <!-- ТОЛЬКО АДМИН: СКЛАДЫ, ПОЛЬЗОВАТЕЛИ, СООБЩЕНИЯ -->
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="/warehouse/modules/warehouses/index.php">Склады</a>
                    <a href="/warehouse/modules/users/index.php">Пользователи</a>
                    <a href="/warehouse/modules/feedback/index.php">Сообщения</a>
                <?php endif; ?>

            <?php endif; ?>
        </div>

        <div class="nav-user">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span style="color: #94a3b8; margin-right: 1rem; font-size: 0.9rem;">
                    <?php 
                        // Красиво выводим роль рядом с именем
                        $role_labels = ['admin' => 'Админ', 'storekeeper' => 'Кладовщик', 'manager' => 'Менеджер'];
                        $role_ru = $role_labels[$_SESSION['role']] ?? $_SESSION['role'];
                        echo htmlspecialchars($_SESSION['username']) . " (" . $role_ru . ")";
                    ?>
                </span>
                <a href="/warehouse/logout.php" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; text-decoration: none;">Выйти</a>
            <?php else: ?>
                <a href="/warehouse/login.php" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; text-decoration: none;">Войти</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container">