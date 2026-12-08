<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Категории товаров</h1>
    <a href="create.php" role="button" style="background: #27ae60; border-color: #27ae60;">+ Добавить категорию</a>
</div>

<table>
    <thead>
        <tr><th>ID</th><th>Название</th><th>Действия</th></tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
        <tr>
            <td><?= $cat['id'] ?></td>
            <td><?= htmlspecialchars($cat['name']) ?></td>
            <td>
                <a href="edit.php?id=<?= $cat['id'] ?>" role="button" style="padding: 5px 10px; font-size: 14px;">✏️</a>
                <a href="delete.php?id=<?= $cat['id'] ?>" role="button" class="secondary" style="padding: 5px 10px; font-size: 14px; background: #e74c3c; border-color: #e74c3c;" onclick="return confirm('Удалить категорию?');">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require '../../includes/footer.php'; ?>