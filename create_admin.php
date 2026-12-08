<?php
// create_admin.php
require 'config/db.php';

$username = 'admin';
$password = 'admin123'; // Пароль для входа
$role = 'admin';

// Генерируем безопасный хэш пароля (встроенная функция PHP, аналог make_password в Django)
$hash = password_hash($password, PASSWORD_DEFAULT);

// Проверяем, нет ли уже такого пользователя
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    echo "Пользователь $username уже существует!";
} else {
    // Добавляем в базу
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
    $stmt->execute([$username, $hash, $role]);
    echo "Администратор успешно создан!<br>";
    echo "Логин: <b>$username</b><br>";
    echo "Пароль: <b>$password</b><br>";
    echo "<i>Обязательно удалите этот файл (create_admin.php) после проверки!</i>";
}