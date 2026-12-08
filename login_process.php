<?php
// login_process.php
session_start();
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Ищем пользователя в базе
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Проверяем, существует ли пользователь и совпадает ли пароль
    if ($user && password_verify($password, $user['password_hash'])) {
        // Пароль верный, создаем сессию
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Перенаправляем на главную
        header("Location: /warehouse/index.php");
        exit;
    } else {
        // Ошибка
        $_SESSION['error'] = "Неверный логин или пароль";
        header("Location: /warehouse/login.php");
        exit;
    }
} else {
    // Если зашли напрямую по ссылке
    header("Location: /warehouse/login.php");
    exit;
}