<?php
// modules/users/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

// Только админ может видеть список пользователей
requireRole(['admin']);

$users = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id")->fetchAll();

// Словарь для красивого вывода ролей
$role_names = [
    'admin' => 'Администратор',
    'storekeeper' => 'Кладовщик',
    'manager' => 'Менеджер'
];

// Цвета для бейджей ролей
$role_badges = [
    'admin' => 'badge-danger',      // Красный
    'storekeeper' => 'badge-primary', // Синий
    'manager' => 'badge-success'    // Зеленый
];
?>

<div class="page-header">
    <h2>Управление пользователями</h2>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none;">+ Добавить пользователя</a>
</div>

<div class="table-container">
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
                <td>
                    <!-- Выводим русское название и цветной бейдж -->
                    <span class="badge <?= $role_badges[$u['role']] ?? 'badge-primary' ?>">
                        <?= $role_names[$u['role']] ?? $u['role'] ?>
                    </span>
                </td>
                <td><?= date('d.m.Y', strtotime($u['created_at'])) ?></td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <!-- Нельзя удалить самого себя -->
                        <div style="display: flex; justify-content: flex-start; gap: 0.5rem;">
                            <a href="delete.php?id=<?= $u['id'] ?>" class="btn btn-danger" style="padding: 0.4rem 0.6rem; font-size: 0.85rem; text-decoration: none; margin: 0;" onclick="return confirm('Удалить пользователя <?= htmlspecialchars($u['username']) ?>?');">🗑️</a>
                        </div>
                    <?php else: ?>
                        <span style="color: #7f8c8d; font-size: 12px;">(Это вы)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require '../../includes/footer.php'; ?>