<?php
// modules/suppliers/create.php
require '../../includes/auth.php';
require '../../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);

    if (empty($name)) {
        $error = 'Название компании обязательно!';
    } else {
        $stmt = $pdo->prepare("INSERT INTO suppliers (name, contact_person, phone) VALUES (?, ?, ?)");
        $stmt->execute([$name, $contact_person, $phone]);
        header("Location: index.php");
        exit;
    }
}
require '../../includes/header.php';
?>
<h1>Добавление поставщика</h1>
<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <label>Название компании *
        <input type="text" name="name" required autofocus>
    </label>
    <label>Контактное лицо
        <input type="text" name="contact_person">
    </label>
    <label>Телефон
        <input type="text" name="phone" placeholder="+7(999)123-45-67">
    </label>
    <button type="submit">Сохранить</button>
    <a href="index.php" role="button" class="secondary">Отмена</a>
</form>
<?php require '../../includes/footer.php'; ?>