<?php
// modules/products/edit.php
require '../../includes/auth.php';
require '../../config/db.php';

// Получаем ID товара из ссылки (например, edit.php?id=5)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

// Получаем данные текущего товара
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// Если товара с таким ID нет — выкидываем обратно в список
if (!$product) {
    header("Location: index.php");
    exit;
}

// Получаем справочники для выпадающих списков
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();

$error = '';

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'] !== '' ? $_POST['category_id'] : null;
    $supplier_id = $_POST['supplier_id'] !== '' ? $_POST['supplier_id'] : null;
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $min_stock = (int)$_POST['min_stock'];

    if (empty($name)) {
        $error = 'Название товара обязательно!';
    } else {
        $update = $pdo->prepare("
            UPDATE products 
            SET name = ?, category_id = ?, supplier_id = ?, quantity = ?, price = ?, min_stock = ? 
            WHERE id = ?
        ");
        $update->execute([$name, $category_id, $supplier_id, $quantity, $price, $min_stock, $id]);

        header("Location: index.php");
        exit;
    }
}

require '../../includes/header.php';
?>

<h1>Редактирование товара</h1>

<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
        <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST">
    <label>Название товара *
        <!-- Обратите внимание: value заполняется данными из БД -->
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </label>

    <div class="grid">
        <label>Категория
            <select name="category_id">
                <option value="">-- Без категории --</option>
                <?php foreach ($categories as $cat): ?>
                    <!-- Проверяем, совпадает ли ID категории с текущей, чтобы выделить её -->
                    <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Поставщик
            <select name="supplier_id">
                <option value="">-- Без поставщика --</option>
                <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= $sup['id'] ?>" <?= $product['supplier_id'] == $sup['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sup['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>

    <div class="grid">
        <label>Количество на складе
            <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="0" required>
        </label>
        
        <label>Цена (₽)
            <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" min="0" required>
        </label>
        
        <label>Мин. остаток
            <input type="number" name="min_stock" value="<?= $product['min_stock'] ?>" min="0" required>
        </label>
    </div>

    <button type="submit">Обновить данные</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>

<?php require '../../includes/footer.php'; ?>