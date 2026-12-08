<?php
// includes/auth.php
session_start();

// Если в сессии нет user_id, значит человек не вошел
if (!isset($_SESSION['user_id'])) {
    // Перенаправляем на страницу входа
    header("Location: /warehouse/login.php");
    exit;
}

// Если нужно ограничить доступ только для админа (на будущее)
function requireAdmin() {
    if ($_SESSION['role'] !== 'admin') {
        die("Доступ запрещен. Требуются права администратора.");
    }
}