<?php
// index.php
require 'includes/auth.php'; // Проверка авторизации
require 'config/db.php';
require 'includes/header.php';

// 1. Получаем общее количество товаров
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

// 2. Получаем количество товаров, которые нужно заказать (quantity < min_stock)
$lowStockCount = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity < min_stock")->fetchColumn();

$totalReserved = $pdo->query("SELECT SUM(reserved_quantity) FROM products")->fetchColumn();

// 3. Получаем последние 5 движений товаров
$stmt = $pdo->query("
    SELECT sm.*, p.name as product_name 
    FROM stock_movements sm 
    JOIN products p ON sm.product_id = p.id 
    ORDER BY sm.movement_date DESC 
    LIMIT 5
");
$recentMovements = $stmt->fetchAll();
?>

<h1>Панель управления складом</h1>

<div class="grid">
    <article class="card">
        <h3>Всего наименований</h3>
        <h2 style="color: #2980b9;"><?= $totalProducts ?></h2>
    </article>
    <article class="card">
        <h3>Требуют заказа</h3>
        <h2 style="color: #e74c3c;"><?= $lowStockCount ?></h2>
    </article>
</div>

<h2>Последние операции</h2>
<?php if (empty($recentMovements)): ?>
    <p>Операций пока нет.</p>
<?php else: ?>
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
            <?php foreach ($recentMovements as $move): ?>
            <tr>
                <td><?= date('d.m.Y H:i', strtotime($move['movement_date'])) ?></td>
                <td><?= htmlspecialchars($move['product_name']) ?></td>
                <td>
                    <?php if ($move['type'] === 'in'): ?>
                        <span style="color: green;">Приход</span>
                    <?php else: ?>
                        <span style="color: red;">Расход</span>
                    <?php endif; ?>
                </td>
                <td><?= $move['quantity'] ?></td>
                <td><?= htmlspecialchars($move['comment'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <article class="card">
    <h3>В резерве (шт)</h3>
    <h2 style="color: #f39c12;"><?= $totalReserved ?: 0 ?></h2>
</article>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>