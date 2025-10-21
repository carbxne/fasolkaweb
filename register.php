<?php
require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Проверка уникальности
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = "Пользователь уже существует.";
    } else {
        $role = ($username === 'admin') ? 'admin' : 'user';
        $stmt = $conn->prepare("INSERT INTO users (fullname, phone, username, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $fullname, $phone, $username, $password, $role);
        $stmt->execute();
        $message = "Регистрация успешна. <a href='login.php'>Войти</a>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
  <a href="index.php" class="green-back-button">← На главную</a>
    <h2>Регистрация</h2>
    <p style="color:red;"><?= $message ?></p>
    <form method="POST">
        <input type="text" name="fullname" placeholder="ФИО" required>
        <input type="text" name="phone" placeholder="Номер телефона" required>
        <input type="text" name="username" placeholder="Имя пользователя" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Зарегистрироваться</button>
    </form>
</body>
</html>
