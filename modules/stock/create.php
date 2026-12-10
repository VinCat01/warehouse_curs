<?php
// modules/stock/create.php
require '../../includes/auth.php';
require '../../config/db.php';

requireRole(['admin', 'manager', 'storekeeper']);

$products = $pdo->query("SELECT id, name, quantity, reserved_quantity FROM products ORDER BY name")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $type = $_POST['type']; 
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $comment = trim($_POST['comment'] ?? '');
    $document_path = null;

    // --- БЛОК ОБРАБОТКИ ФАЙЛА ---
    if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['document']['tmp_name'];
        $fileName = $_FILES['document']['name'];
        $fileSize = $_FILES['document']['size'];
        
        $fileMimeType = mime_content_type($fileTmpPath);
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
        
        if (!in_array($fileMimeType, $allowedTypes)) {
            $error = 'Ошибка: Разрешены только PDF, JPG и PNG файлы.';
        } elseif ($fileSize > 5 * 1024 * 1024) {
            $error = 'Ошибка: Файл слишком большой (максимум 5 МБ).';
        } else {
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = uniqid('doc_', true) . '.' . $extension;
            
            $uploadFileDir = UPLOAD_DIR; 
            if (!is_dir($uploadFileDir)) { mkdir($uploadFileDir, 0777, true); }
            
            $dest_path = $uploadFileDir . $newFileName;
            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $document_path = $newFileName;
            } else {
                $error = 'Ошибка при сохранении файла на сервере.';
            }
        }
    }

    if (!$product_id || !in_array($type, ['in', 'out']) || $quantity <= 0) {
        $error = 'Пожалуйста, выберите товар и укажите корректное количество.';
    } elseif (mb_strlen($comment) > 255) {
        $error = 'Комментарий слишком длинный.';
    }

    if (empty($error)) {
        try {
            $pdo->beginTransaction();
            
            // Получаем данные товара, включая его склад (warehouse_id)
            $stmt = $pdo->prepare("SELECT quantity, reserved_quantity, name, warehouse_id FROM products WHERE id = ? FOR UPDATE");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            $available = $product['quantity'] - $product['reserved_quantity'];

            if ($type === 'out' && $available < $quantity) {
                $error = "Недостаточно свободного товара '{$product['name']}'! Свободно: {$available} шт.";
                $pdo->rollBack();
            } else {
                // Берем склад напрямую из карточки товара
                $warehouse_id = $product['warehouse_id'];

                $stmt = $pdo->prepare("INSERT INTO stock_movements (product_id, warehouse_id, type, quantity, comment, document_path) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$product_id, $warehouse_id, $type, $quantity, $comment, $document_path]);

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
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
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
    <form method="POST" enctype="multipart/form-data">
        
        <!-- Убрали выбор склада, оставили только выбор товара -->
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
                    <option value="in">⬆️ Приход (Поступление)</option>
                    <option value="out">⬇️ Расход (Списание)</option>
                </select>
            </label>
            <label>Количество *
                <input type="number" name="quantity" min="1" value="1" required>
            </label>
        </div>

        <label>Комментарий (номер накладной)
            <input type="text" name="comment" placeholder="Накладная №...">
        </label>

        <label>Скан накладной (PDF, JPG, PNG до 5 МБ)
            <input type="file" name="document" accept=".pdf, .jpg, .jpeg, .png" style="padding: 0.5rem;">
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Провести операцию</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>