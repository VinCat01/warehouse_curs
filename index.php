<?php
// index.php
require 'includes/auth.php';
require 'config/db.php';
require 'includes/header.php';

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$lowStockCount = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity - reserved_quantity < min_stock")->fetchColumn();
$totalReserved = $pdo->query("SELECT SUM(reserved_quantity) FROM products")->fetchColumn();

$stmt = $pdo->query("
    SELECT sm.*, p.name as product_name 
    FROM stock_movements sm 
    JOIN products p ON sm.product_id = p.id 
    ORDER BY sm.movement_date DESC LIMIT 5
");
$recentMovements = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2 style="margin: 0;">Панель управления</h2>
    <a href="modules/stock/create.php" class="btn btn-primary" style="text-decoration: none; padding: 0.6rem 1rem;">+ Новая операция</a>
</div>

<div class="stat-grid">
    <!-- Кликабельная карточка: Всего товаров -->
    <a href="modules/products/index.php" class="stat-card-link">
        <div class="stat-card">
            <h3>Всего наименований</h3>
            <h2><?= $totalProducts ?></h2>
        </div>
    </a>

    <!-- Кликабельная карточка: В резерве -->
    <a href="modules/reservations/index.php" class="stat-card-link">
        <div class="stat-card warning">
            <h3>В резерве (шт)</h3>
            <h2><?= $totalReserved ?: 0 ?></h2>
        </div>
    </a>

    <!-- Кликабельная карточка: Требуют заказа (с фильтром) -->
    <a href="modules/products/index.php?low_stock=1" class="stat-card-link">
        <div class="stat-card danger">
            <h3>Требуют заказа</h3>
            <h2><?= $lowStockCount ?></h2>
        </div>
    </a>
</div>

<h3 style="margin-bottom: 1rem;">Последние операции</h3>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Товар</th>
                <th>Тип</th>
                <th>Кол-во</th>
                <th>Комментарий</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($recentMovements)): ?>
                <tr><td colspan="5" style="text-align: center; color: #64748b;">Операций пока нет</td></tr>
            <?php else: ?>
                <?php foreach ($recentMovements as $move): ?>
                <tr>
                    <td style="white-space: nowrap;"><?= date('d.m.Y H:i', strtotime($move['movement_date'])) ?></td>
                    <td><strong><?= htmlspecialchars($move['product_name']) ?></strong></td>
                    <td>
                        <?php if ($move['type'] === 'in'): ?>
                            <span class="badge badge-success">Приход</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Расход</span>
                        <?php endif; ?>
                    </td>
                    <td><b><?= $move['quantity'] ?></b> шт.</td>
                    <td style="color: #64748b;"><?= htmlspecialchars($move['comment'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'includes/footer.php'; ?>