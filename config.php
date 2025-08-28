<?php
// Параметри підключення до бази даних
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // замініть на вашого користувача БД
define('DB_PASS', ''); // замініть на ваш пароль БД
define('DB_NAME', 'honey_shop');

// Підключення до бази даних
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Перевірка з'єднання
if ($conn->connect_error) {
    die("Помилка підключення до бази даних: " . $conn->connect_error);
}

// Встановлення кодування UTF-8
$conn->set_charset("utf8");

// Функція для безпечного отримання даних з БД
function db_escape($conn, $string) {
    return $conn->real_escape_string($string);
}
?>