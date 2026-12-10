<?php
// download.php
require 'includes/auth.php'; // Защита от неавторизованного доступа
require 'config/db.php';     // Подключаем конфиг, где лежит UPLOAD_DIR!

if (isset($_GET['file'])) {
    // basename защищает от взлома путей (Directory Traversal)
    $fileName = basename($_GET['file']); 
    $filePath = UPLOAD_DIR . $fileName;

    if (file_exists($filePath)) {
        // Отдаем файл браузеру
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($filePath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        die('Файл не найден по пути: ' . htmlspecialchars($filePath)); // Добавил вывод пути для отладки
    }
} else {
    header("Location: index.php");
    exit;
}
?>