<?php
// feedback_process.php
session_start();
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. ПРОВЕРКА HONEYPOT (ловушки для ботов)
    // Если поле "website" не пустое — это бот, отправляем ошибку
    if (!empty($_POST['website'])) {
        header("Location: feedback.php?error=bot");
        exit;
    }

    // 2. ПРОВЕРКА КАПЧИ
    $captcha_answer = filter_input(INPUT_POST, 'captcha_answer', FILTER_VALIDATE_INT);
    $correct_answer = $_SESSION['captcha_a'] + $_SESSION['captcha_b'];

    if ($captcha_answer !== $correct_answer) {
        // Неверный ответ. Генерируем новую капчу для следующей попытки
        unset($_SESSION['captcha_a']);
        unset($_SESSION['captcha_b']);
        header("Location: feedback.php?error=captcha");
        exit;
    }

    // 3. СБОР И ВАЛИДАЦИЯ ДАННЫХ
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        header("Location: feedback.php?error=empty");
        exit;
    }

    // 4. СОХРАНЕНИЕ В БАЗУ ДАННЫХ
    try {
        $stmt = $pdo->prepare("INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);

        // Уничтожаем капчу в сессии, чтобы нельзя было отправить форму повторно
        unset($_SESSION['captcha_a']);
        unset($_SESSION['captcha_b']);

        // Перенаправляем с сообщением об успехе (PRG - Post/Redirect/Get)
        header("Location: feedback.php?success=1");
        exit;

    } catch (Exception $e) {
        die("Ошибка при сохранении: " . $e->getMessage());
    }

} else {
    header("Location: feedback.php");
    exit;
}