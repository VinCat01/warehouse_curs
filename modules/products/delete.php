<?php
// modules/products/delete.php
require '../../includes/auth.php';
require '../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

// В любом случае возвращаемся в список
header("Location: index.php");
exit;