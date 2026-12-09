<?php
// modules/products/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

// ==========================================
// 1. ЛОГИКА ФИЛЬТРАЦИИ
// ==========================================
$search = trim($_GET['search'] ?? '');
$filter_category = $_GET['category_id'] ?? '';
$filter_supplier = $_GET['supplier_id'] ?? '';
// Новый фильтр: только товары, требующие заказа (связано с дашбордом)
$filter_low_stock = isset($_GET['low_stock']) && $_GET['low_stock'] == 1;

// ==========================================
// 2. ЛОГИКА СОРТИРОВКИ
// ==========================================
$sort = $_GET['sort'] ?? 'id';
$order = strtolower($_GET['order'] ?? 'desc');

// Белый список для сортировки (ЗАЩИТА ОТ SQL-ИНЪЕКЦИЙ)
$allowed_sorts = [
    'name'      => 'p.name',
    'category'  => 'c.name',
    'supplier'  => 's.name',
    'price'     => 'p.price',
    'quantity'  => 'p.quantity',
    'reserved'  => 'p.reserved_quantity',
    'available' => '(p.quantity - p.reserved_quantity)',
    'id'        => 'p.id'
];

if (!array_key_exists($sort, $allowed_sorts)) {
    $sort = 'id';
}
$order = ($order === 'asc') ? 'ASC' : 'DESC';
$order_sql = "ORDER BY " . $allowed_sorts[$sort] . " " . $order;

// ==========================================
// 3. СБОРКА SQL-ЗАПРОСА (Фильтры + Сортировка)
// ==========================================
$where_clauses = [];
$params = [];

if ($search !== '') {
    $where_clauses[] = "p.name LIKE ?";
    $params[] = "%$search%";
}
if ($filter_category !== '') {
    $where_clauses[] = "p.category_id = ?";
    $params[] = $filter_category;
}
if ($filter_supplier !== '') {
    $where_clauses[] = "p.supplier_id = ?";
    $params[] = $filter_supplier;
}
// Добавляем условие для «Требующих заказа»
if ($filter_low_stock) {
    $where_clauses[] = "(p.quantity - p.reserved_quantity) < p.min_stock";
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Выполняем запрос
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name, s.name as supplier_name 
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    $where_sql
    $order_sql
");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Получаем справочники для выпадающих списков
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT id, name FROM suppliers ORDER BY name")->fetchAll();

// ==========================================
// 4. ФУНКЦИЯ ДЛЯ ГЕНЕРАЦИИ ССЫЛОК СОРТИРОВКИ
// ==========================================
function sortLink($column, $title) {
    global $sort, $order, $search, $filter_category, $filter_supplier, $filter_low_stock;
    
    $new_order = ($sort === $column && $order === 'ASC') ? 'desc' : 'asc';
    $arrow = '';
    if ($sort === $column) {
        $arrow = ($order === 'ASC') ? ' ⬆️' : ' ⬇️';
    } else {
        $arrow = ' <span style="opacity: 0.3;">↕</span>';
    }
    
    // Сохраняем текущие фильтры при клике на сортировку
    $query = http_build_query([
        'sort' => $column,
        'order' => $new_order,
        'search' => $search,
        'category_id' => $filter_category,
        'supplier_id' => $filter_supplier,
        'low_stock' => $filter_low_stock ? 1 : '' // <--- Сохраняем фильтр с дашборда
    ]);
    
    return "<a href='?{$query}' style='color: inherit; text-decoration: none; display: block; width: 100%;' title='Сортировать по: {$title}'>{$title}{$arrow}</a>";
}
?>

<!-- Шапка страницы -->
<div class="page-header">
    <div>
        <h2 style="margin: 0; display: inline-block;">Список товаров</h2>
        <?php if ($filter_low_stock): ?>
            <span class="badge badge-danger" style="margin-left: 1rem; vertical-align: middle;">
                Только требующие заказа 
                <a href="index.php" style="color: inherit; text-decoration: none; margin-left: 5px;" title="Сбросить фильтр">✖</a>
            </span>
        <?php endif; ?>
    </div>
    <a href="create.php" class="btn btn-primary" style="text-decoration: none;">+ Добавить товар</a>
</div>

<!-- ПАНЕЛЬ ФИЛЬТРОВ -->
<article class="card" style="margin-bottom: 1.5rem; padding: 1.5rem;">
    <form method="GET" style="margin: 0;">
        <!-- align-items: end выравнивает все инпуты и кнопки по нижнему краю -->
        <div class="filter-grid" style="display: grid; grid-template-columns: minmax(200px, 2fr) minmax(160px, 1.2fr) minmax(160px, 1.2fr) auto; gap: 1rem; align-items: end;">
            
            <label style="margin: 0;">
                <span style="font-size: 0.85rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Поиск по названию</span>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Например: Ноутбук" style="width: 100%; margin: 0;">
            </label>

            <label style="margin: 0;">
                <span style="font-size: 0.85rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Категория</span>
                <select name="category_id" style="width: 100%; margin: 0;">
                    <option value="">Все категории</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $filter_category == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label style="margin: 0;">
                <span style="font-size: 0.85rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Поставщик</span>
                <select name="supplier_id" style="width: 100%; margin: 0;">
                    <option value="">Все поставщики</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?= $sup['id'] ?>" <?= $filter_supplier == $sup['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sup['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <input type="hidden" name="order" value="<?= htmlspecialchars($order) ?>">
            <?php if ($filter_low_stock): ?>
                <input type="hidden" name="low_stock" value="1">
            <?php endif; ?>

            <!-- Блок кнопок на Flexbox -->
            <div style="display: flex; gap: 0.5rem; height: 45px;">
                <button type="submit" class="btn btn-primary" style="margin: 0; padding: 0 1rem; display: flex; justify-content: center; align-items: center; height: 100%;">Применить</button>
                
                <?php if ($search || $filter_category || $filter_supplier || $filter_low_stock): ?>
                    <a href="index.php" class="btn" style="background: #e2e8f0; color: #334155; text-decoration: none; margin: 0; padding: 0 1rem; display: flex; justify-content: center; align-items: center; height: 100%;">Сброс</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</article>

<!-- ТАБЛИЦА С ТОВАРАМИ -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th><?= sortLink('name', 'Товар') ?></th>
                <th><?= sortLink('category', 'Категория') ?></th>
                <th><?= sortLink('supplier', 'Поставщик') ?></th>
                <th><?= sortLink('price', 'Цена') ?></th>
                <th><?= sortLink('quantity', 'Всего') ?></th>
                <th><?= sortLink('reserved', 'В резерве') ?></th>
                <th><?= sortLink('available', 'Свободно') ?></th>
                <th style="text-align: right; width: 100px;">Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: #64748b; padding: 3rem !important;">
                        По вашему запросу ничего не найдено. <br><br>
                        <a href="index.php" class="btn btn-primary" style="text-decoration: none; padding: 0.5rem 1rem;">Сбросить фильтры</a>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p): 
                    $available = $p['quantity'] - $p['reserved_quantity'];
                ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($p['name']) ?></strong><br>
                        <small style="color: #94a3b8;">ID: <?= $p['id'] ?></small>
                    </td>
                    <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></td>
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
                        <!-- Кнопки действий (flex чтобы не ехали) -->
                        <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                            <a href="edit.php?id=<?= $p['id'] ?>" class="btn" style="background: #f1f5f9; color: #0f172a; padding: 0.4rem 0.6rem; font-size: 0.85rem; text-decoration: none; margin: 0;">✏️</a>
                            <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-danger" style="padding: 0.4rem 0.6rem; font-size: 0.85rem; text-decoration: none; margin: 0;" onclick="return confirm('Удалить товар?');">🗑️</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require '../../includes/footer.php'; ?>