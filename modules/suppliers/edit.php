<?php
// modules/suppliers/edit.php
require '../../includes/auth.php';
require '../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch();
if (!$supplier) { header("Location: index.php"); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);

    if (empty($name)) {
        $error = 'Название компании обязательно!';
    } else {
        $update = $pdo->prepare("UPDATE suppliers SET name = ?, contact_person = ?, phone = ? WHERE id = ?");
        $update->execute([$name, $contact_person, $phone, $id]);
        header("Location: index.php");
        exit;
    }
}
require '../../includes/header.php';
?>
<h1>Редактирование поставщика</h1>
<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <label>Название компании *
        <input type="text" name="name" value="<?= htmlspecialchars($supplier['name']) ?>" required>
    </label>
    <label>Контактное лицо
        <input type="text" name="contact_person" value="<?= htmlspecialchars($supplier['contact_person'] ?? '') ?>">
    </label>
    <label>Телефон
        <input type="text" name="phone" value="<?= htmlspecialchars($supplier['phone'] ?? '') ?>">
    </label>
    <button type="submit">Обновить</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>
<?php require '../../includes/footer.php'; ?>