<?php
require '../../includes/auth.php';
require '../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    // В базе у нас ON DELETE SET NULL для товаров. 
    // Если удалить категорию, у товаров category_id станет NULL.
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: index.php");
exit;