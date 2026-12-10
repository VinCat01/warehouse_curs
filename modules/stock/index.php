<?php
// modules/stock/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$stmt = $pdo->query("
    SELECT sm.*, p.name as product_name 
    FROM stock_movements sm 
    JOIN products p ON sm.product_id = p.id 
    ORDER BY sm.movement_date DESC, sm.id DESC
");
$movements = $stmt->fetchAll();
?>

<div class="page-header">
    <h2>Движение товаров</h2>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none;">+ Оформить операцию</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Товар</th>
                <th>Тип операции</th>
                <th>Количество</th>
                <th>Комментарий</th>
                <th>Документ</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($movements)): ?>
                <tr><td colspan="6" style="text-align: center;">Операций пока нет</td></tr>
            <?php else: ?>
                <?php foreach ($movements as $m): ?>
                <tr>
                    <td><?= date('d.m.Y H:i', strtotime($m['movement_date'])) ?></td>
                    <td><strong><?= htmlspecialchars($m['product_name']) ?></strong></td>
                    <td>
                        <?php if ($m['type'] === 'in'): ?>
                            <span class="badge badge-success">Приход</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Расход</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $m['quantity'] ?> шт.</td>
                    <td><?= htmlspecialchars($m['comment'] ?? '—') ?></td>
                    <td>
                        <!-- Вывод ссылки на скачивание -->
                        <?php if (!empty($m['document_path'])): ?>
                            <a href="/warehouse/download.php?file=<?= htmlspecialchars($m['document_path']) ?>" target="_blank" class="badge badge-primary" style="text-decoration: none;">📄 Скачать</a>
                        <?php else: ?>
                            <span style="color: #cbd5e1;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require '../../includes/footer.php'; ?>