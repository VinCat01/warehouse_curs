<?php
// modules/products/create.php
require '../../includes/auth.php';
require '../../config/db.php';

// Получаем категории и поставщиков для выпадающих списков
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();

$error = '';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'] ?: null;
    $supplier_id = $_POST['supplier_id'] ?: null;
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $min_stock = (int)$_POST['min_stock'];

    // Простейшая валидация (на сервере)
    if (empty($name)) {
        $error = 'Название товара обязательно!';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO products (name, category_id, supplier_id, quantity, price, min_stock) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $category_id, $supplier_id, $quantity, $price, $min_stock]);

        header("Location: index.php");
        exit;
    }
}

require '../../includes/header.php';
?>

<h1>Добавление товара</h1>

<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
        <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <label>Название товара *
        <input type="text" name="name" required>
    </label>

    <div class="grid">
        <label>Категория
            <select name="category_id">
                <option value="">-- Без категории --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Поставщик
            <select name="supplier_id">
                <option value="">-- Без поставщика --</option>
                <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>

    <div class="grid">
        <label>Количество на складе
            <input type="number" name="quantity" value="0" min="0" required>
        </label>
        
        <label>Цена (₽)
            <input type="number" step="0.01" name="price" value="0.00" min="0" required>
        </label>
        
        <label>Мин. остаток (для уведомления)
            <input type="number" name="min_stock" value="5" min="0" required>
        </label>
    </div>

    <button type="submit">Сохранить товар</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>

<?php require '../../includes/footer.php'; ?>