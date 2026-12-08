<?php
require '../../includes/auth.php';
require '../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();
if (!$category) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $update = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $update->execute([$name, $id]);
        header("Location: index.php");
        exit;
    }
}
require '../../includes/header.php';
?>
<h1>Редактирование категории</h1>
<form method="POST">
    <label>Название категории
        <input type="text" name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
    </label>
    <button type="submit">Обновить</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>
<?php require '../../includes/footer.php'; ?>