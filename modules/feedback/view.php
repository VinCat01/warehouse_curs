<?php
// modules/feedback/view.php
require '../../includes/auth.php';
require '../../config/db.php';

// Получаем ID сообщения из ссылки
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

// Запрашиваем сообщение из базы
$stmt = $pdo->prepare("SELECT * FROM feedback WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();

// Если сообщения с таким ID нет — возвращаем в список
if (!$msg) {
    header("Location: index.php");
    exit;
}

require '../../includes/header.php';
?>

<div style="margin-bottom: 20px;">
    <a href="index.php" role="button" class="secondary" style="padding: 8px 15px; font-size: 14px;">← Назад к списку</a>
</div>

<article style="padding: 30px; border-left: 5px solid #3498db;">
    <header style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
        <h2 style="margin-bottom: 10px;">Сообщение от: <?= htmlspecialchars($msg['name']) ?></h2>
        <div style="color: #7f8c8d; font-size: 15px;">
            <strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a> <br>
            <strong>Дата отправки:</strong> <?= date('d.m.Y в H:i', strtotime($msg['created_at'])) ?>
        </div>
    </header>

    <section style="font-size: 16px; line-height: 1.6; white-space: pre-wrap;">
        <?php 
        // htmlspecialchars защищает от XSS, nl2br сохраняет переносы строк (Enter) из формы
        echo nl2br(htmlspecialchars($msg['message'])); 
        ?>
    </section>
</article>

<?php require '../../includes/footer.php'; ?>