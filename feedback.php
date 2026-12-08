<?php
// feedback.php
session_start();

// Генерируем случайные числа для капчи, если их еще нет в сессии
if (!isset($_SESSION['captcha_a'])) {
    $_SESSION['captcha_a'] = rand(1, 9);
    $_SESSION['captcha_b'] = rand(1, 9);
}

require 'includes/header.php';
?>

<h1>Обратная связь</h1>
<p>Есть вопрос по работе склада? Напишите нам!</p>

<!-- Вывод сообщения об успехе (если оно есть в GET-параметрах) -->
<?php if (isset($_GET['success'])): ?>
    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
        ✅ Спасибо! Ваше сообщение успешно отправлено. Мы свяжемся с вами.
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
        ❌ Ошибка: Неверно решен пример (защита от ботов) или не заполнены поля.
    </div>
<?php endif; ?>

<form action="feedback_process.php" method="POST" style="max-width: 600px;">
    
    <!-- HONEYPOT: Скрытое поле для ботов. Настоящий человек его не увидит и не заполнит -->
    <div style="display: none;">
        <label>Не заполняйте это поле
            <input type="text" name="website" tabindex="-1" autocomplete="off">
        </label>
    </div>

    <label>Ваше имя *
        <input type="text" name="name" required>
    </label>
    
    <label>Email *
        <input type="email" name="email" required>
    </label>
    
    <label>Сообщение *
        <textarea name="message" rows="5" required></textarea>
    </label>

    <!-- CAPTCHA -->
    <label>Защита от ботов: Сколько будет <?= $_SESSION['captcha_a'] ?> + <?= $_SESSION['captcha_b'] ?>? *
        <input type="number" name="captcha_answer" required placeholder="Введите ответ">
    </label>

    <button type="submit">Отправить сообщение</button>
</form>

<?php require 'includes/footer.php'; ?>