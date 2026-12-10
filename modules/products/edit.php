<?php
require '../../includes/auth.php';
require '../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { header("Location: index.php"); exit; }

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
$warehouses = $pdo->query("SELECT * FROM warehouses ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    $category_id = $_POST['category_id'] !== '' ? $_POST['category_id'] : null;
    $supplier_id = $_POST['supplier_id'] !== '' ? $_POST['supplier_id'] : null;
    $warehouse_id = $_POST['warehouse_id'] !== '' ? $_POST['warehouse_id'] : null;
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $min_stock = (int)$_POST['min_stock'];

    if (empty($name)) {
        $error = 'Название товара обязательно!';
    } else {
        $update = $pdo->prepare("
            UPDATE products 
            SET name = ?, description = ?, category_id = ?, supplier_id = ?, warehouse_id = ?, quantity = ?, price = ?, min_stock = ? 
            WHERE id = ?
        ");
        $update->execute([$name, $description, $category_id, $supplier_id, $warehouse_id, $quantity, $price, $min_stock, $id]);
        header("Location: index.php");
        exit;
    }
}
require '../../includes/header.php';
?>
<div class="page-header"><h2>Редактирование товара</h2></div>
<?php if ($error): ?><div style="background: #ffcccc; color: #cc0000; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;"><?= $error ?></div><?php endif; ?>

<article class="card" style="max-width: 800px; margin: 0 auto;">
    <form method="POST">
        <label>Название товара *
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </label>
        <label>Описание товара
            <textarea name="description" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </label>

        <div class="form-grid">
            <label>Категория
                <select name="category_id">
                    <option value="">-- Без категории --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Поставщик
                <select name="supplier_id">
                    <option value="">-- Без поставщика --</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?= $sup['id'] ?>" <?= $product['supplier_id'] == $sup['id'] ? 'selected' : '' ?>><?= htmlspecialchars($sup['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Склад
                <select name="warehouse_id">
                    <option value="">-- Без склада --</option>
                    <?php foreach ($warehouses as $w): ?>
                        <option value="<?= $w['id'] ?>" <?= $product['warehouse_id'] == $w['id'] ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="form-grid">
            <label>Количество <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="0" required></label>
            <label>Цена (₽) <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" min="0" required></label>
            <label>Мин. остаток <input type="number" name="min_stock" value="<?= $product['min_stock'] ?>" min="0" required></label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Обновить данные</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>
<?php require '../../includes/footer.php'; ?>