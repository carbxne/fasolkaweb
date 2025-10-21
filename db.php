<?php
$host = 'localhost';
$db = 'ddd';
$user = 'root';
$pass = ''; // Измените, если нужен пароль

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Ошибка подключения к базе данных: " . $conn->connect_error);
}
?>
