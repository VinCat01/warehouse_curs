<?php
// modules/stock/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

// Получаем историю движений с названиями товаров
$stmt = $pdo->query("
    SELECT sm.*, p.name as product_name 
    FROM stock_movements sm 
    JOIN products p ON sm.product_id = p.id 
    ORDER BY sm.movement_date DESC, sm.id DESC
");
$movements = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Движение товаров</h1>
    <a href="create.php" role="button" style="background: #27ae60; border-color: #27ae60;">+ Оформить операцию</a>
</div>

<table>
    <thead>
        <tr>
            <th>Дата</th>
            <th>Товар</th>
            <th>Тип операции</th>
            <th>Количество</th>
            <th>Комментарий</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($movements)): ?>
            <tr><td colspan="5" style="text-align: center;">Операций пока нет</td></tr>
        <?php else: ?>
            <?php foreach ($movements as $m): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($m['movement_date'])) ?></td>
                <td><strong><?= htmlspecialchars($m['product_name']) ?></strong></td>
                <td>
                    <?php if ($m['type'] === 'in'): ?>
                        <span style="color: #27ae60; font-weight: bold;">⬆️ Приход</span>
                    <?php else: ?>
                        <span style="color: #e74c3c; font-weight: bold;">⬇️ Расход</span>
                    <?php endif; ?>
                </td>
                <td><?= $m['quantity'] ?> шт.</td>
                <td><?= htmlspecialchars($m['comment'] ?? '—') ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php require '../../includes/footer.php'; ?>