<?php
// modules/users/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$users = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id")->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Управление пользователями</h1>
    <a href="create.php" role="button" style="background: #27ae60; border-color: #27ae60;">+ Добавить пользователя</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Логин</th>
            <th>Роль</th>
            <th>Дата создания</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
            <td><?= $u['role'] === 'admin' ? 'Администратор' : 'Пользователь' ?></td>
            <td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
            <td>
                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <!-- Нельзя удалить самого себя -->
                    <a href="delete.php?id=<?= $u['id'] ?>" role="button" class="secondary" style="padding: 5px 10px; font-size: 14px; background: #e74c3c; border-color: #e74c3c;" onclick="return confirm('Удалить пользователя <?= htmlspecialchars($u['username']) ?>?');">🗑️</a>
                <?php else: ?>
                    <span style="color: #7f8c8d; font-size: 12px;">(Это вы)</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require '../../includes/footer.php'; ?>