<?php
// modules/suppliers/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
?>
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Поставщики</h1>
    <a href="create.php" role="button" style="background: #27ae60; border-color: #27ae60;">+ Добавить поставщика</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Название компании</th>
            <th>Контактное лицо</th>
            <th>Телефон</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($suppliers)): ?>
            <tr><td colspan="5" style="text-align: center;">Поставщиков пока нет</td></tr>
        <?php else: ?>
            <?php foreach ($suppliers as $sup): ?>
            <tr>
                <td><?= $sup['id'] ?></td>
                <td><strong><?= htmlspecialchars($sup['name']) ?></strong></td>
                <td><?= htmlspecialchars($sup['contact_person'] ?? '—') ?></td>
                <td><?= htmlspecialchars($sup['phone'] ?? '—') ?></td>
                <td>
                    <a href="edit.php?id=<?= $sup['id'] ?>" role="button" style="padding: 5px 10px; font-size: 14px;">✏️</a>
                    <a href="delete.php?id=<?= $sup['id'] ?>" role="button" class="secondary" style="padding: 5px 10px; font-size: 14px; background: #e74c3c; border-color: #e74c3c;" onclick="return confirm('Удалить поставщика?');">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require '../../includes/footer.php'; ?>