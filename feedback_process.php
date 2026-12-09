<?php
session_start();
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!empty($_POST['website'])) {
        header("Location: feedback.php?error=bot");
        exit;
    }

    $captcha_answer = filter_input(INPUT_POST, 'captcha_answer', FILTER_VALIDATE_INT);
    $correct_answer = $_SESSION['captcha_a'] + $_SESSION['captcha_b'];

    if ($captcha_answer !== $correct_answer) {
        unset($_SESSION['captcha_a']);
        unset($_SESSION['captcha_b']);
        header("Location: feedback.php?error=captcha");
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        header("Location: feedback.php?error=empty");
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);

        unset($_SESSION['captcha_a']);
        unset($_SESSION['captcha_b']);

        header("Location: feedback.php?success=1");
        exit;

    } catch (Exception $e) {
        die("Ошибка при сохранении: " . $e->getMessage());
    }

} else {
    header("Location: feedback.php");
    exit;
}