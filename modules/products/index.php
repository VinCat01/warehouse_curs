<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$search = trim($_GET['search'] ?? '');
$filter_category = $_GET['category_id'] ?? '';
$filter_supplier = $_GET['supplier_id'] ?? '';
$filter_warehouse = $_GET['warehouse_id'] ?? ''; // Новый фильтр
$filter_low_stock = isset($_GET['low_stock']) && $_GET['low_stock'] == 1;

$sort = $_GET['sort'] ?? 'id';
$order = strtolower($_GET['order'] ?? 'desc');

$allowed_sorts = [
    'name' => 'p.name', 'category' => 'c.name', 'supplier' => 's.name',
    'warehouse' => 'w.name', // Новая сортировка
    'price' => 'p.price', 'quantity' => 'p.quantity',
    'reserved' => 'p.reserved_quantity', 'available' => '(p.quantity - p.reserved_quantity)', 'id' => 'p.id'
];
if (!array_key_exists($sort, $allowed_sorts)) { $sort = 'id'; }
$order = ($order === 'asc') ? 'ASC' : 'DESC';
$order_sql = "ORDER BY " . $allowed_sorts[$sort] . " " . $order;

$where_clauses = [];
$params = [];
if ($search !== '') { $where_clauses[] = "p.name LIKE ?"; $params[] = "%$search%"; }
if ($filter_category !== '') { $where_clauses[] = "p.category_id = ?"; $params[] = $filter_category; }
if ($filter_supplier !== '') { $where_clauses[] = "p.supplier_id = ?"; $params[] = $filter_supplier; }
if ($filter_warehouse !== '') { $where_clauses[] = "p.warehouse_id = ?"; $params[] = $filter_warehouse; } // Условие фильтра
if ($filter_low_stock) { $where_clauses[] = "(p.quantity - p.reserved_quantity) < p.min_stock"; }

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, s.name as supplier_name, w.name as warehouse_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    LEFT JOIN suppliers s ON p.supplier_id = s.id 
    LEFT JOIN warehouses w ON p.warehouse_id = w.id 
    $where_sql 
    $order_sql
");
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT id, name FROM suppliers ORDER BY name")->fetchAll();
$warehouses = $pdo->query("SELECT id, name FROM warehouses ORDER BY name")->fetchAll();

function sortLink($column, $title) {
    global $sort, $order, $search, $filter_category, $filter_supplier, $filter_warehouse, $filter_low_stock;
    $new_order = ($sort === $column && $order === 'ASC') ? 'desc' : 'asc';
    $arrow = ($sort === $column) ? (($order === 'ASC') ? ' ⬆️' : ' ⬇️') : ' <span style="opacity: 0.3;">↕</span>';
    $query = http_build_query([
        'sort' => $column, 'order' => $new_order, 'search' => $search, 
        'category_id' => $filter_category, 'supplier_id' => $filter_supplier, 
        'warehouse_id' => $filter_warehouse, 'low_stock' => $filter_low_stock ? 1 : ''
    ]);
    return "<a href='?{$query}' style='color: inherit; text-decoration: none; display: block; width: 100%;'>{$title}{$arrow}</a>";
}
?>

<div class="page-header">
    <div>
        <h2 style="margin: 0; display: inline-block;">Список товаров</h2>
        <?php if ($filter_low_stock): ?><span class="badge badge-danger" style="margin-left: 1rem; vertical-align: middle;">Только требующие заказа <a href="index.php" style="color: inherit; text-decoration: none; margin-left: 5px;">✖</a></span><?php endif; ?>
    </div>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none;">+ Добавить товар</a>
</div>

<article class="card" style="margin-bottom: 1.5rem; padding: 1.5rem;">
    <form method="GET" style="margin: 0;">
        <div class="filter-grid" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 0.5rem; align-items: end;">
            <label style="margin: 0;"><span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">ПОИСК</span><input type="text" name="search" value="<?= htmlspecialchars($search) ?>" style="width: 100%; margin: 0; padding: 0.5rem;"></label>
            <label style="margin: 0;"><span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">КАТЕГОРИЯ</span><select name="category_id" style="width: 100%; margin: 0; padding: 0.5rem;"><option value="">Все</option><?php foreach ($categories as $cat): ?><option value="<?= $cat['id'] ?>" <?= $filter_category == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option><?php endforeach; ?></select></label>
            <label style="margin: 0;"><span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">ПОСТАВЩИК</span><select name="supplier_id" style="width: 100%; margin: 0; padding: 0.5rem;"><option value="">Все</option><?php foreach ($suppliers as $sup): ?><option value="<?= $sup['id'] ?>" <?= $filter_supplier == $sup['id'] ? 'selected' : '' ?>><?= htmlspecialchars($sup['name']) ?></option><?php endforeach; ?></select></label>
            <label style="margin: 0;"><span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">СКЛАД</span><select name="warehouse_id" style="width: 100%; margin: 0; padding: 0.5rem;"><option value="">Все</option><?php foreach ($warehouses as $w): ?><option value="<?= $w['id'] ?>" <?= $filter_warehouse == $w['id'] ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></label>
            
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>"><input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">
            <?php if ($filter_low_stock): ?><input type="hidden" name="low_stock" value="1"><?php endif; ?>
            
            <div style="display: flex; gap: 0.5rem; height: 42px;">
                <button type="submit" class="btn btn-primary" style="margin: 0; padding: 0 1rem; height: 100%;">ОК</button>
                <?php if ($search || $filter_category || $filter_supplier || $filter_warehouse || $filter_low_stock): ?><a href="index.php" class="btn" style="background: #e2e8f0; color: #334155; text-decoration: none; margin: 0; padding: 0 1rem; height: 100%; display: flex; align-items: center;">Сброс</a><?php endif; ?>
            </div>
        </div>
    </form>
</article>

<div class="table-container">
    <table>
        <thead><tr><th><?= sortLink('name', 'Товар') ?></th><th><?= sortLink('warehouse', 'Склад') ?></th><th><?= sortLink('category', 'Категория') ?></th><th><?= sortLink('price', 'Цена') ?></th><th><?= sortLink('quantity', 'Всего') ?></th><th><?= sortLink('reserved', 'Резерв') ?></th><th><?= sortLink('available', 'Свободно') ?></th><th style="text-align: right;">Действия</th></tr></thead>
        <tbody>
            <?php if (empty($products)): ?><tr><td colspan="8" style="text-align: center;">Ничего не найдено.</td></tr>
            <?php else: foreach ($products as $p): $available = $p['quantity'] - $p['reserved_quantity']; ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($p['name']) ?></strong><br>
                        <?php if (!empty($p['description'])): ?>
                            <small style="color: #64748b;" title="<?= htmlspecialchars($p['description']) ?>"><?= mb_strimwidth(htmlspecialchars($p['description']), 0, 30, '...') ?></small><br>
                        <?php endif; ?>
                        <small style="color: #94a3b8;">ID: <?= $p['id'] ?></small>
                    </td>
                    <td><?= htmlspecialchars($p['warehouse_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($p['category_name'] ?? '—') ?><br><small style="color:#94a3b8"><?= htmlspecialchars($p['supplier_name'] ?? '') ?></small></td>
                    <td><b><?= number_format($p['price'], 2, '.', ' ') ?> ₽</b></td>
                    <td><?= $p['quantity'] ?></td>
                    <td><?php if ($p['reserved_quantity'] > 0): ?><span class="badge badge-warning"><?= $p['reserved_quantity'] ?></span><?php else: ?><span style="color: #cbd5e1;">0</span><?php endif; ?></td>
                    <td><?php if ($available < $p['min_stock']): ?><span class="badge badge-danger"><?= $available ?> ⚠️</span><?php else: ?><span style="font-weight: bold; color: #10b981;"><?= $available ?></span><?php endif; ?></td>
                    <td style="text-align: right;"><div style="display: flex; justify-content: flex-end; gap: 0.5rem;"><a href="edit.php?id=<?= $p['id'] ?>" class="btn" style="background: #f1f5f9; color: #0f172a; padding: 0.4rem 0.6rem; margin: 0;">✏️</a><a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger" style="padding: 0.4rem 0.6rem; margin: 0;" onclick="return confirm('Удалить?');">🗑️</a></div></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>
<?php require '../../includes/footer.php'; ?>