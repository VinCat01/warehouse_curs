<?php
// includes/auth.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /warehouse/login.php");
    exit;
}

// Функция для проверки конкретной роли
function requireRole($allowed_roles) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        die("
            <div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                <h1 style='color:#e74c3c;'>⛔ Доступ запрещен</h1>
                <p>У вашей роли (<b>{$_SESSION['role']}</b>) нет прав для просмотра этой страницы.</p>
                <a href='/warehouse/index.php'>Вернуться на главную</a>
            </div>
        ");
    }
}
?>