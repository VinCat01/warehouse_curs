<?php
// modules/suppliers/delete.php
require '../../includes/auth.php';
require '../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    // Благодаря ON DELETE SET NULL в БД, товары этого поставщика не удалятся, 
    // а просто останутся без поставщика (supplier_id станет NULL)
    $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: index.php");
exit;