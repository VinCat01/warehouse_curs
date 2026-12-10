<?php
require '../../includes/auth.php';
require '../../config/db.php';
requireRole(['admin']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    // Если склад привязан к движениям, SQL выдаст ошибку. Перехватываем её.
    try {
        $stmt = $pdo->prepare("DELETE FROM warehouses WHERE id = ?");
        $stmt->execute([$id]);
    } catch (Exception $e) {
        die("Ошибка: Нельзя удалить склад, так как по нему уже есть движения товаров. <a href='index.php'>Назад</a>");
    }
}
header("Location: index.php");
exit;