<?php
require '../../includes/auth.php';
require '../../config/db.php';
requireRole(['admin']); // Строго админ
require '../../includes/header.php';

$warehouses = $pdo->query("SELECT * FROM warehouses ORDER BY id")->fetchAll();
?>
<div class="page-header">
    <h2>Настройки складов</h2>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none;">+ Добавить склад</a>
</div>
<div class="table-container">
    <table>
        <thead><tr><th>ID</th><th>Название</th><th>Адрес</th><th style="text-align: right;">Действия</th></tr></thead>
        <tbody>
            <?php foreach ($warehouses as $w): ?>
            <tr>
                <td><?= $w['id'] ?></td>
                <td><strong><?= htmlspecialchars($w['name']) ?></strong></td>
                <td><?= htmlspecialchars($w['address'] ?? '—') ?></td>
                <td style="text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                        <a href="edit.php?id=<?= $w['id'] ?>" class="btn" style="background: #f1f5f9; color: #0f172a; padding: 0.4rem 0.6rem; margin: 0;">✏️</a>
                        <a href="delete.php?id=<?= $w['id'] ?>" class="btn btn-danger" style="padding: 0.4rem 0.6rem; margin: 0;" onclick="return confirm('Удалить склад?');">🗑️</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require '../../includes/footer.php'; ?>