<?php
require '../../includes/auth.php';
require '../../config/db.php';
requireRole(['admin']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM warehouses WHERE id = ?");
$stmt->execute([$id]);
$warehouse = $stmt->fetch();
if (!$warehouse) { header("Location: index.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    if (!empty($name)) {
        $update = $pdo->prepare("UPDATE warehouses SET name = ?, address = ? WHERE id = ?");
        $update->execute([$name, $address, $id]);
        header("Location: index.php");
        exit;
    } else { $error = 'Название обязательно!'; }
}
require '../../includes/header.php';
?>
<div class="page-header"><h2>Редактирование склада</h2></div>
<?php if ($error): ?><div style="background: #ffcccc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?= $error ?></div><?php endif; ?>
<article class="card" style="max-width: 600px; margin: 0 auto;">
    <form method="POST">
        <label>Название склада *<input type="text" name="name" value="<?= htmlspecialchars($warehouse['name']) ?>" required></label>
        <label>Адрес<input type="text" name="address" value="<?= htmlspecialchars($warehouse['address'] ?? '') ?>"></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>
<?php require '../../includes/footer.php'; ?>