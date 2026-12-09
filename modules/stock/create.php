<?php
// modules/stock/create.php
require '../../includes/auth.php';
require '../../config/db.php';

$products = $pdo->query("SELECT id, name, quantity, reserved_quantity FROM products ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $type = $_POST['type']; 
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');

    if (!$product_id || !in_array($type, ['in', 'out']) || $quantity <= 0) {
        $error = 'Пожалуйста, заполните все поля корректно (количество должно быть больше 0).';
    } elseif (mb_strlen($comment) > 255) {
        $error = 'Комментарий слишком длинный (максимум 255 символов).';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT quantity, reserved_quantity, name FROM products WHERE id = ? FOR UPDATE");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            $available = $product['quantity'] - $product['reserved_quantity'];

            if ($type === 'out' && $available < $quantity) {
                $error = "Недостаточно свободного товара '{$product['name']}'!<br>
                          Всего на складе: {$product['quantity']} шт.<br>
                          В резерве: {$product['reserved_quantity']} шт.<br>
                          <b>Свободно для списания: {$available} шт.</b>";
                $pdo->rollBack();
            } else {
                $stmt = $pdo->prepare("INSERT INTO stock_movements (product_id, type, quantity, comment) VALUES (?, ?, ?, ?)");
                $stmt->execute([$product_id, $type, $quantity, $comment]);

                if ($type === 'in') {
                    $updateStock = $pdo->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
                } else {
                    $updateStock = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                }
                $updateStock->execute([$quantity, $product_id]);

                $pdo->commit();
                header("Location: index.php");
                exit;
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Ошибка при выполнении операции: ' . $e->getMessage();
        }
    }
}

require '../../includes/header.php';
?>

<div class="page-header">
    <h2>Оформить движение товара</h2>
</div>

<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: bold; line-height: 1.5;">
        <?= $error ?>
    </div>
<?php endif; ?>

<article class="card" style="max-width: 800px; margin: 0 auto;">
    <form method="POST">
        <label>Выберите товар *
            <select name="product_id" required>
                <option value="">-- Выберите товар --</option>
                <?php foreach ($products as $p): 
                    $avail = $p['quantity'] - $p['reserved_quantity'];
                ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['name']) ?> 
                        (Всего: <?= $p['quantity'] ?>, Резерв: <?= $p['reserved_quantity'] ?>, Свободно: <?= $avail ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="form-grid">
            <label>Тип операции *
                <select name="type" required>
                    <option value="in">⬆️ Приход (Поступление на склад)</option>
                    <option value="out">⬇️ Расход (Списание / Продажа)</option>
                </select>
            </label>

            <label>Количество *
                <input type="number" name="quantity" min="1" value="1" required>
            </label>
        </div>

        <label>Комментарий (например, номер накладной)
            <input type="text" name="comment" placeholder="Накладная №...">
        </label>

        <!-- ИСПОЛЬЗУЕМ НОВЫЙ КЛАСС FORM-ACTIONS -->
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Провести операцию</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>