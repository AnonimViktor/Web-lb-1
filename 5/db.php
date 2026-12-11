<?php
define('DB_HOST', 'db');
define('DB_USER', 'root');
define('DB_PASSWORD', getenv('LAB_DB_PASSWORD'));
define('DB_NAME', 'lab5_data');

try {
    $mysql = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    $mysql->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Не удалось подключиться к базе данных: ' . $e->getMessage());
}
