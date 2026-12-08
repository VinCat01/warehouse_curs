<?php
// modules/reservations/index.php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../includes/header.php';

$error = '';
$success = '';

// 1. Обработка СОЗДАНИЯ резерва
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $qty = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $client_name = trim($_POST['client_name'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if ($product_id && $qty > 0 && !empty($client_name)) {
        
        if (mb_strlen($client_name) > 150) {
            $error = "Имя клиента слишком длинное (максимум 150 символов).";
        } else {
            try {
                // ОТКРЫВАЕМ ТРАНЗАКЦИЮ ДО ПРОВЕРКИ
                $pdo->beginTransaction();

                // FOR UPDATE блокирует строку товара, чтобы никто другой не мог её изменить в этот момент
                $stmt = $pdo->prepare("SELECT quantity, reserved_quantity, name FROM products WHERE id = ? FOR UPDATE");
                $stmt->execute([$product_id]);
                $prod = $stmt->fetch();
                
                $available = $prod['quantity'] - $prod['reserved_quantity'];

                if ($qty > $available) {
                    $error = "Нельзя зарезервировать $qty шт. Товара '{$prod['name']}' свободно только $available шт.";
                    $pdo->rollBack(); // Откатываем, так как резервировать нечего
                } else {
                    // А) Записываем в таблицу резервов
                    $insert = $pdo->prepare("INSERT INTO reservations (product_id, client_name, quantity, comment) VALUES (?, ?, ?, ?)");
                    $insert->execute([$product_id, $client_name, $qty, $comment]);

                    // Б) Обновляем общий счетчик резерва в товаре
                    $update = $pdo->prepare("UPDATE products SET reserved_quantity = reserved_quantity + ? WHERE id = ?");
                    $update->execute([$qty, $product_id]);

                    $pdo->commit();
                    $success = "Успешно зарезервировано $qty шт. для клиента: " . htmlspecialchars($client_name);
                }
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $error = "Ошибка БД: " . $e->getMessage();
            }
        }
    } else {
        $error = "Заполните все обязательные поля (клиент, количество > 0).";
    }
}

// 2. Обработка ОТМЕНЫ резерва
if (isset($_GET['cancel'])) {
    $res_id = filter_input(INPUT_GET, 'cancel', FILTER_VALIDATE_INT);
    if ($res_id) {
        try {
            $pdo->beginTransaction();
            
            // Получаем данные резерва перед удалением
            $stmt = $pdo->prepare("SELECT product_id, quantity FROM reservations WHERE id = ?");
            $stmt->execute([$res_id]);
            $res = $stmt->fetch();

            if ($res) {
                // А) Удаляем из таблицы резервов
                $pdo->prepare("DELETE FROM reservations WHERE id = ?")->execute([$res_id]);
                
                // Б) Уменьшаем общий счетчик в товаре
                $pdo->prepare("UPDATE products SET reserved_quantity = reserved_quantity - ? WHERE id = ?")
                    ->execute([$res['quantity'], $res['product_id']]);
            }
            
            $pdo->commit();
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = "Ошибка при отмене: " . $e->getMessage();
        }
    }
}

// Получаем товары для выпадающего списка
$products = $pdo->query("SELECT id, name, quantity, reserved_quantity FROM products ORDER BY name")->fetchAll();

// Получаем список активных резервов
$reservations = $pdo->query("
    SELECT r.*, p.name as product_name 
    FROM reservations r
    JOIN products p ON r.product_id = p.id
    ORDER BY r.created_at DESC
")->fetchAll();
?>

<h1>Резервирование товаров</h1>

<?php if ($error): ?> <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $error ?></div> <?php endif; ?>
<?php if ($success): ?> <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $success ?></div> <?php endif; ?>

<div class="grid">
    <!-- Форма создания резерва -->
    <article>
        <h3>Зарезервировать товар</h3>
        <form method="POST">
            <label>Клиент / Заказчик *
                <input type="text" name="client_name" placeholder="ООО Ромашка / Иванов И.И." required>
            </label>
            
            <label>Товар *
                <select name="product_id" required>
                    <option value="">-- Выберите --</option>
                    <?php foreach ($products as $p): 
                        $avail = $p['quantity'] - $p['reserved_quantity'];
                    ?>
                        <option value="<?= $p['id'] ?>" <?= $avail <= 0 ? 'disabled' : '' ?>>
                            <?= htmlspecialchars($p['name']) ?> (Свободно: <?= $avail ?> шт.)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            
            <label>Количество *
                <input type="number" name="quantity" min="1" value="1" required>
            </label>

            <label>Комментарий (номер заказа, сроки)
                <input type="text" name="comment" placeholder="Заказ №123 от 20.10">
            </label>
            
            <button type="submit">Зарезервировать</button>
        </form>
    </article>
    
    <!-- Таблица активных резервов -->
    <article>
        <h3>Активные резервы</h3>
        <table>
            <thead>
                <tr>
                    <th>Клиент</th>
                    <th>Товар</th>
                    <th>Кол-во</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservations)): ?>
                    <tr><td colspan="4" style="text-align: center;">Нет активных резервов</td></tr>
                <?php else: ?>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($r['client_name']) ?></strong><br>
                            <small style="color: #7f8c8d;"><?= htmlspecialchars($r['comment'] ?? '') ?></small>
                        </td>
                        <td><?= htmlspecialchars($r['product_name']) ?></td>
                        <td style="color: #f39c12; font-weight: bold;"><?= $r['quantity'] ?> шт.</td>
                        <td>
                            <a href="index.php?cancel=<?= $r['id'] ?>" role="button" class="secondary" style="padding: 2px 8px; font-size: 12px; background: #e74c3c; border-color: #e74c3c;" onclick="return confirm('Снять этот резерв?');">Отменить</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </article>
</div>

<?php require '../../includes/footer.php'; ?>