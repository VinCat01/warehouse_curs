<?php
// modules/categories/create.php
require '../../includes/auth.php';
require '../../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: index.php");
        exit;
    } else {
        $error = 'Название категории обязательно для заполнения!';
    }
}
require '../../includes/header.php';
?>

<div class="page-header">
    <h2>Добавление категории</h2>
</div>

<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <?= $error ?>
    </div>
<?php endif; ?>

<article class="card" style="max-width: 600px; margin: 0 auto;">
    <form method="POST">
        <label>Название категории *
            <input type="text" name="name" required autofocus placeholder="Например: Электроника">
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>