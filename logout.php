<?php
// logout.php
session_start();
session_unset(); // Очищаем переменные сессии
session_destroy(); // Уничтожаем сессию
header("Location: /warehouse/login.php");
exit;