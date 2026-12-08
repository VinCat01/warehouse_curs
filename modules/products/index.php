<?php
// modules/products/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

// Получаем все товары с названиями категорий и поставщиков
$stmt = $pdo->query("
    SELECT 
        p.*, 
        c.name as category_name, 
        s.name as supplier_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Список товаров</h1>
    <a href="create.php" role="button" style="background: #27ae60; border-color: #27ae60;">+ Добавить товар</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Поставщик</th>
            <th>Всего</th>
            <th>В резерве</th>
            <th>Свободно</th>
            <th>Цена (₽)</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr><td colspan="7" style="text-align: center;">Товаров пока нет</td></tr>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></td>
                                <td><?= $p['quantity'] ?></td>
                <td>
                    <?php if ($p['reserved_quantity'] > 0): ?>
                        <span style="color: #f39c12; font-weight: bold;"><?= $p['reserved_quantity'] ?></span>
                    <?php else: ?>
                        0
                    <?php endif; ?>
                </td>
                <td>
                    <?php 
                        $available = $p['quantity'] - $p['reserved_quantity'];
                        if ($available < $p['min_stock']): 
                    ?>
                        <span style="color: #e74c3c; font-weight: bold;"><?= $available ?> ⚠️</span>
                    <?php else: ?>
                        <strong><?= $available ?></strong>
                    <?php endif; ?>
                </td>
                <td><?= number_format($p['price'], 2, '.', ' ') ?></td>
                <td>
                    <a href="edit.php?id=<?= $p['id'] ?>" role="button" style="padding: 5px 10px; font-size: 14px;">✏️</a>
                    <a href="delete.php?id=<?= $p['id'] ?>" role="button" class="secondary" style="padding: 5px 10px; font-size: 14px; background: #e74c3c; border-color: #e74c3c;" onclick="return confirm('Удалить товар?');">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require '../../includes/footer.php'; ?>