<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<div class="page-header">
    <h2>Категории товаров</h2>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none;">+ Добавить ...</a>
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