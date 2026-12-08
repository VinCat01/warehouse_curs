<?php
// modules/products/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$stmt = $pdo->query("
    SELECT p.*, c.name as category_name, s.name as supplier_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2 style="margin: 0;">Список товаров</h2>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none; padding: 0.6rem 1rem;">+ Добавить товар</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Товар</th>
                <th>Категория / Поставщик</th>
                <th>Цена</th>
                <th>Всего</th>
                <th>В резерве</th>
                <th>Свободно</th>
                <th style="text-align: right;">Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): 
                $available = $p['quantity'] - $p['reserved_quantity'];
            ?>
            <tr>
                <td>
                    <strong><?= htmlspecialchars($p['name']) ?></strong><br>
                    <small style="color: #94a3b8;">ID: <?= $p['id'] ?></small>
                </td>
                <td>
                    <?= htmlspecialchars($p['category_name'] ?? '—') ?><br>
                    <small style="color: #64748b;"><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></small>
                </td>
                <td><b><?= number_format($p['price'], 2, '.', ' ') ?> ₽</b></td>
                <td><?= $p['quantity'] ?></td>
                <td>
                    <?php if ($p['reserved_quantity'] > 0): ?>
                        <span class="badge badge-warning"><?= $p['reserved_quantity'] ?></span>
                    <?php else: ?>
                        <span style="color: #cbd5e1;">0</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($available < $p['min_stock']): ?>
                        <span class="badge badge-danger" title="Ниже мин. остатка"><?= $available ?> ⚠️</span>
                    <?php else: ?>
                        <span style="font-weight: bold; color: #10b981;"><?= $available ?></span>
                    <?php endif; ?>
                </td>
                <td style="text-align: right;">
                    <a href="edit.php?id=<?= $p['id'] ?>" class="btn" style="background: #f1f5f9; color: #0f172a; padding: 0.4rem 0.8rem; font-size: 0.85rem; text-decoration: none; margin-right: 0.5rem;">✏️</a>
                    <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; text-decoration: none;" onclick="return confirm('Удалить?');">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require '../../includes/footer.php'; ?>