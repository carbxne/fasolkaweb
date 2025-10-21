<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

// Список допустимых улиц
$valid_addresses = [
    'углянец' => [
        'Весенняя', 'Виноградная', 'Вишневая', 'Ворошилова', 'Высоцкого', 'Гагарина',
        'Гоголя', 'Грибоедова', 'Дачный переулок', 'Дружбы', 'Есенина', 'Жукова',
        'Жукова переулок', 'Земская', 'Кедровая', 'Колхозная', 'Кольцова', 'Комарова',
        'Кораблинова', 'Космонавтов', 'Крайняя', 'Курортная', 'Кутузова', 'Лермонтова',
        'Лесная', 'Липовая', 'Ломоносова', 'Луговая', 'Маршака', 'Мичурина',
        'Молодёжная', 'Народная', 'Никитина', 'Новая', 'Парковая', 'Победы',
        'Подгорная', 'Пушкина', 'Садовый переулок', 'Свободы', 'Совхозная',
        'Солнечный переулок', 'Студенческая', 'Суворова', 'Тургенева', 'Центральная',
        'Циолковского', 'Черняховского', 'Чехова', 'Юбилейная', 'Ясная', '9 Мая'
    ],
    'подлесный' => [
        'Железнодорожная', 'Сосновая', 'Спортивная', 'Степная', 'Тенистая',
        'Ф. Энгельса', 'Фруктовая', 'Цветочная', 'Школьная'
    ]
];

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $village = $_POST['village'] ?? '';
    $street = $_POST['street'] ?? '';
    $house_number = $_POST['house_number'] ?? '';

    $village_lc = mb_strtolower($village);
    $street_lc = mb_strtolower($street);

    if (!array_key_exists($village_lc, $valid_addresses) || 
        !in_array($street, $valid_addresses[$village_lc])) {
        $errors[] = "Выбранный адрес недоступен для доставки.";
    }

    if (empty($house_number) || !preg_match('/^\d+$/', $house_number)) {
        $errors[] = "Укажите корректный номер дома.";
    }

    // Проверяем, что выбрано хотя бы одно количество товара > 0
    $quantity_selected = false;
    if (!empty($_POST['quantity']) && is_array($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $qty) {
            if ((int)$qty > 0) {
                $quantity_selected = true;
                break;
            }
        }
    }
    if (!$quantity_selected) {
        $errors[] = "Выберите хотя бы один товар.";
    }

    if (empty($errors)) {
        $full_address = "$village, ул. $street, д. $house_number";

        // Рассчитаем итоговую сумму
        $total_price = 0.0;
        foreach ($_POST['quantity'] as $product_id => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                // Получаем цену продукта из базы
                $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $stmt->bind_result($price);
                $stmt->fetch();
                $stmt->close();

                $total_price += $price * $qty;
            }
        }

        $stmt = $conn->prepare("INSERT INTO orders (user_id, address, total_price) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $user_id, $full_address, $total_price);

        $stmt->execute();
        $order_id = $stmt->insert_id;
        $stmt->close();

        foreach ($_POST['quantity'] as $product_id => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $order_id, $product_id, $qty);
                $stmt->execute();
                $stmt->close();
            }
        }
        $success = "Заказ оформлен успешно, оплата при доставке.";
    }
}

$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оформление заказа</title>
    <link rel="stylesheet" href="assets/css/order.css">
    <style>
        .products-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center; /* Центрируем товары */
            margin: 0 auto;
            max-width: 1000px;
        }
        .product-card {
            border: 1px solid #ccc;
            padding: 10px;
            width: 150px;
            text-align: center;
            box-sizing: border-box;
            border-radius: 6px;
            background: #fafafa;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .message.error {
            background-color: #f8d7da;
            color: #842029;
        }
        .message.success {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        label, select, input {
            display: block;
            margin-bottom: 15px;
            font-size: 16px;
        }
        input[type=number] {
            width: 70px;
            padding: 5px;
            font-size: 14px;
        }
        button {
            font-size: 18px;
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
        }
        button:hover {
            background-color: #218838;
        }
        #total-price {
            font-size: 18px;
            margin: 20px auto;
            font-weight: bold;
            max-width: 1000px;
            text-align: center;
        }
    </style>
</head>
<body>
    <a href="index.php" class="green-back-button">← На главную</a>

    <h2>Оформить заказ</h2>

    <?php if (!empty($errors)): ?>
        <div class="message error">
            <?php foreach ($errors as $error) echo "<p>$error</p>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <label for="village">Населённый пункт:</label>
        <select name="village" id="village" required>
            <option value="">-- Выберите --</option>
            <option value="Углянец" <?= (isset($_POST['village']) && $_POST['village'] == 'Углянец') ? 'selected' : '' ?>>Углянец</option>
            <option value="Подлесный" <?= (isset($_POST['village']) && $_POST['village'] == 'Подлесный') ? 'selected' : '' ?>>Подлесный</option>
        </select>

        <label for="street">Улица:</label>
        <select name="street" id="street" required>
            <option value="">-- Сначала выберите населённый пункт --</option>
        </select>

        <label for="house_number">Номер дома:</label>
        <select name="house_number" id="house_number" required>
            <option value="">-- Выберите номер дома --</option>
        </select>

        <h3>Выберите товары:</h3>
        <div class="products-grid">
        <?php while ($row = $products->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="max-width: 100%; height: auto;">
                <div class="name"><?= htmlspecialchars($row['name']) ?></div>
                <div class="price"><?= htmlspecialchars($row['price']) ?>₽</div>
                <input type="number" name="quantity[<?= $row['id'] ?>]" min="0" value="<?= (isset($_POST['quantity'][$row['id']]) ? (int)$_POST['quantity'][$row['id']] : 0) ?>" aria-label="Количество <?= htmlspecialchars($row['name']) ?>">
            </div>
        <?php endwhile; ?>
        </div>

        <div id="total-price">Итоговая сумма: 0 ₽</div>

        <button type="submit">Оформить заказ</button>
    </form>

    <script>
        const streetsByVillage = {
            "Углянец": [
                "Весенняя", "Виноградная", "Вишневая", "Ворошилова", "Высоцкого", "Гагарина",
                "Гоголя", "Грибоедова", "Дачный переулок", "Дружбы", "Есенина", "Жукова",
                "Жукова переулок", "Земская", "Кедровая", "Колхозная", "Кольцова", "Комарова",
                "Кораблинова", "Космонавтов", "Крайняя", "Курортная", "Кутузова", "Лермонтова",
                "Лесная", "Липовая", "Ломоносова", "Луговая", "Маршака", "Мичурина",
                "Молодёжная", "Народная", "Никитина", "Новая", "Парковая", "Победы",
                "Подгорная", "Пушкина", "Садовый переулок", "Свободы", "Совхозная",
                "Солнечный переулок", "Студенческая", "Суворова", "Тургенева", "Центральная",
                "Циолковского", "Черняховского", "Чехова", "Юбилейная", "Ясная", "9 Мая"
            ],
            "Подлесный": [
                "Железнодорожная", "Сосновая", "Спортивная", "Степная", "Тенистая",
                "Ф. Энгельса", "Фруктовая", "Цветочная", "Школьная"
            ]
        };

        // Генерируем номера домов от 1 до 35
        const houseNumbers = Array.from({length: 35}, (_, i) => i + 1);

        function populateStreets(village) {
            const streetSelect = document.getElementById('street');
            streetSelect.innerHTML = '<option value="">-- Выберите улицу --</option>';

            if (streetsByVillage[village]) {
                streetsByVillage[village].forEach(function(street) {
                    const option = document.createElement('option');
                    option.value = street;
                    option.textContent = street;
                    streetSelect.appendChild(option);
                });
            }
        }

        function populateHouseNumbers() {
            const houseSelect = document.getElementById('house_number');
            houseSelect.innerHTML = '<option value="">-- Выберите номер дома --</option>';
            houseNumbers.forEach(num => {
                const option = document.createElement('option');
                option.value = num;
                option.textContent = num;
                houseSelect.appendChild(option);
            });
        }

        document.getElementById('village').addEventListener('change', function () {
            populateStreets(this.value);
            populateHouseNumbers();
        });

        window.addEventListener('DOMContentLoaded', () => {
            const selectedVillage = "<?= isset($_POST['village']) ? addslashes($_POST['village']) : '' ?>";
            const selectedStreet = "<?= isset($_POST['street']) ? addslashes($_POST['street']) : '' ?>";
            const selectedHouse = "<?= isset($_POST['house_number']) ? addslashes($_POST['house_number']) : '' ?>";

            if (selectedVillage) {
                populateStreets(selectedVillage);
                populateHouseNumbers();
                if (selectedStreet) {
                    document.getElementById('street').value = selectedStreet;
                }
                if (selectedHouse) {
                    document.getElementById('house_number').value = selectedHouse;
                }
            }

            // Подсчет суммы при загрузке
            updateTotal();
        });

        // --- Счётчик суммы ---
        function updateTotal() {
            const productCards = document.querySelectorAll('.product-card');
            const totalPriceEl = document.getElementById('total-price');
            let total = 0;

            productCards.forEach(card => {
                const input = card.querySelector('input[type=number]');
                const qty = parseInt(input.value) || 0;
                const priceText = card.querySelector('.price').textContent;
                const price = parseFloat(priceText.replace('₽', '').trim());

                total += qty * price;
            });

            totalPriceEl.textContent = `Итоговая сумма: ${total.toFixed(2)} ₽`;
        }

        document.querySelectorAll('.product-card input[type=number]').forEach(input => {
            input.addEventListener('input', updateTotal);
        });
    </script>
</body>
</html>
