<?php
require 'db.php';
session_start();

if ($_SESSION['role'] !== 'admin') {
    die("Доступ запрещён");
}

// Обновление статуса
if (isset($_POST['order_id'], $_POST['status'])) {
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $_POST['status'], $_POST['order_id']);
    $stmt->execute();
    $stmt->close();
}

// Удаление заказа
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM orders WHERE id=$id");
}

// Получение заказов с username, phone и fullname
$orders = $conn->query("
    SELECT orders.*, users.username, users.phone, users.fullname FROM orders
    JOIN users ON users.id = orders.user_id
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
    <a href="index.php" class="green-back-button">← На главную</a>
    <div class="orders-container">
        <h2>Все заказы</h2>

        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="order-card">
                <b>Пользователь (логин):</b> <?= htmlspecialchars($order['username']) ?><br>
                <b>ФИО:</b> <?= htmlspecialchars($order['fullname'] ?? '—') ?><br>
                <b>Телефон:</b> <?= htmlspecialchars($order['phone'] ?? '—') ?><br>
                <b>Адрес:</b> <?= htmlspecialchars($order['address']) ?><br>
                <b>Статус:</b> <?= htmlspecialchars($order['status']) ?><br>
                <b>Дата:</b> <?= htmlspecialchars($order['created_at']) ?><br>

                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <select name="status">
                        <option <?= $order['status']=='в процессе'?'selected':'' ?>>в процессе</option>
                        <option <?= $order['status']=='выполнено'?'selected':'' ?>>выполнено</option>
                        <option <?= $order['status']=='отказано'?'selected':'' ?>>отказано</option>
                    </select>
                    <button type="submit">Сохранить</button>
                    <a href="?delete=<?= $order['id'] ?>" onclick="return confirm('Удалить заказ?')">Удалить</a>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
