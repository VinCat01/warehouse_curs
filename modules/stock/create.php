<?php
// modules/stock/create.php
require '../../includes/auth.php';
require '../../config/db.php';

// Получаем товары для выпадающего списка (с учетом резервов)
$products = $pdo->query("SELECT id, name, quantity, reserved_quantity FROM products ORDER BY name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $type = $_POST['type']; // 'in' или 'out'
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');

    // 1. Базовая валидация
    if (!$product_id || !in_array($type, ['in', 'out']) || $quantity <= 0) {
        $error = 'Пожалуйста, заполните все поля корректно (количество должно быть больше 0).';
    } elseif (mb_strlen($comment) > 255) {
        $error = 'Комментарий слишком длинный (максимум 255 символов).';
    } else {
        // 2. Выполнение операции с использованием ТРАНЗАКЦИИ
        try {
            // Открываем транзакцию до SELECT
            $pdo->beginTransaction();

            // Получаем текущие остатки товара и блокируем строку (FOR UPDATE)
            $stmt = $pdo->prepare("SELECT quantity, reserved_quantity, name FROM products WHERE id = ? FOR UPDATE");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            // Считаем, сколько РЕАЛЬНО свободно (Всего минус Резерв)
            $available = $product['quantity'] - $product['reserved_quantity'];

            // Проверка для расхода (нельзя списать больше, чем свободно)
            if ($type === 'out' && $available < $quantity) {
                $error = "Недостаточно свободного товара '{$product['name']}'!<br>
                          Всего на складе: {$product['quantity']} шт.<br>
                          В резерве: {$product['reserved_quantity']} шт.<br>
                          <b>Свободно для списания: {$available} шт.</b>";
                $pdo->rollBack(); // Откатываем транзакцию, так как списывать нечего
            } else {
                // А) Записываем в историю движений
                $stmt = $pdo->prepare("INSERT INTO stock_movements (product_id, type, quantity, comment) VALUES (?, ?, ?, ?)");
                $stmt->execute([$product_id, $type, $quantity, $comment]);

                // Б) Обновляем физический остаток в таблице товаров
                if ($type === 'in') {
                    $updateStock = $pdo->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
                } else {
                    $updateStock = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                }
                $updateStock->execute([$quantity, $product_id]);

                // В) Фиксируем изменения
                $pdo->commit();

                header("Location: index.php");
                exit;
            }

        } catch (Exception $e) {
            // Если что-то пошло не так, откатываем всё назад
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Ошибка при выполнении операции: ' . $e->getMessage();
        }
    }
}

require '../../includes/header.php';
?>

<!-- Внутри файла modules/stock/create.php, после вывода ошибки: -->
<article class="card" style="max-width: 800px; margin: 0 auto;">
    <form method="POST">
        <label>Выберите товар *
            <select name="product_id" required>
                <option value="">-- Выберите товар --</option>
                <?php foreach ($products as $p): 
                    $avail = $p['quantity'] - $p['reserved_quantity'];
                ?>
                    <option value="<?= $p['id'] ?>">
                        <?= htmlspecialchars($p['name']) ?> (Свободно: <?= $avail ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="form-grid">
            <label>Тип операции *
                <select name="type" required>
                    <option value="in">⬆️ Приход</option>
                    <option value="out">⬇️ Расход</option>
                </select>
            </label>

            <label>Количество *
                <input type="number" name="quantity" min="1" value="1" required>
            </label>
        </div>

        <label>Комментарий
            <input type="text" name="comment" placeholder="Накладная №...">
        </label>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Провести операцию</button>
            <a href="index.php" class="btn" style="background: #e2e8f0; color: #334155; text-decoration: none; padding: 0.75rem 1.5rem;">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>