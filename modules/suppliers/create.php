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

<div class="page-header">
    <h2>Добавление поставщика</h2>
</div>

<?php if ($error): ?>
    <div style="background: #ffcccc; color: #cc0000; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <?= $error ?>
    </div>
<?php endif; ?>

<article class="card" style="max-width: 800px; margin: 0 auto;">
    <form method="POST">
        <label>Название компании *
            <input type="text" name="name" required autofocus placeholder="ООО Ромашка">
        </label>

        <div class="form-grid">
            <label>Контактное лицо
                <input type="text" name="contact_person" placeholder="Иванов Иван Иванович">
            </label>
            
            <label>Телефон
                <input type="text" name="phone" placeholder="+7(999)123-45-67">
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Сохранить поставщика</button>
            <a href="index.php" class="btn btn-cancel">Отмена</a>
        </div>
    </form>
</article>

<?php require '../../includes/footer.php'; ?>