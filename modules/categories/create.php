<?php
require '../../includes/auth.php';
require '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: index.php");
        exit;
    }
}
require '../../includes/header.php';
?>
<h1>Добавление категории</h1>
<form method="POST">
    <label>Название категории
        <input type="text" name="name" required autofocus>
    </label>
    <button type="submit">Сохранить</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>
<?php require '../../includes/footer.php'; ?>