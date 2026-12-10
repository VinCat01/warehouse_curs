<?php
require '../../includes/auth.php';
require '../../config/db.php';
requireRole(['admin']);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO warehouses (name, address) VALUES (?, ?)");
        $stmt->execute([$name, $address]);
        header("Location: index.php");
        exit;
    } else { $error = 'Название обязательно!'; }
}
require '../../includes/header.php';
?>
<div class="page-header"><h2>Добавление склада</h2></div>
<?php if ($error): ?><div style="background: #ffcccc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;"><?= $error ?></div><?php endif; ?>
<article class="card" style="max-width: 600px; margin: 0 auto;">
    <form method="POST">
        <label>Название склада *<input type="text" name="name" required autofocus></label>
        <label>Адрес<input type="text" name="address"></label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>
<?php require '../../includes/footer.php'; ?>