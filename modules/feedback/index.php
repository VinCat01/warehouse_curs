<?php
// modules/feedback/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$messages = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC")->fetchAll();
?>

<h1>Сообщения от пользователей</h1>

<table>
    <thead>
        <tr>
            <th>Дата</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Сообщение</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($messages)): ?>
            <tr><td colspan="5" style="text-align: center;">Сообщений пока нет</td></tr>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
            <tr>
                <td style="white-space: nowrap;"><?= date('d.m.Y H:i', strtotime($msg['created_at'])) ?></td>
                <td><strong><?= htmlspecialchars($msg['name']) ?></strong></td>
                <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a></td>
                <td>
                    <?php 
                    // Безопасно экранируем текст
                    $safe_message = htmlspecialchars($msg['message']);
                    // Если текст длиннее 80 символов, обрезаем и добавляем троеточие
                    if (mb_strlen($safe_message) > 80) {
                        echo mb_substr($safe_message, 0, 80) . '...';
                    } else {
                        echo $safe_message;
                    }
                    ?>
                </td>
                <td>
                    <a href="view.php?id=<?= $msg['id'] ?>" role="button" style="padding: 5px 10px; font-size: 14px; background: #3498db; border-color: #3498db;">👁️ Читать</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require '../../includes/footer.php'; ?>