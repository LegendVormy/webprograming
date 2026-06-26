<?php
// Переменные для хранения результатов
$get_result = null;
$auth_result = null;
$register_result = null;
$pizza_result = null;
$filter_result = null;

// ============ ЗАДАНИЕ 1: GET-запрос ============
if (isset($_GET['task1_submit'])) {
    $get_result = [
        'name' => isset($_GET['task1_name']) ? $_GET['task1_name'] : '',
        'age' => isset($_GET['task1_age']) ? $_GET['task1_age'] : '',
        'city' => isset($_GET['task1_city']) ? $_GET['task1_city'] : ''
    ];
}

// ============ ЗАДАНИЕ 2: Авторизация (POST) ============
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['auth_submit'])) {
    $login = isset($_POST['login']) ? $_POST['login'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    if ($login == 'admin' && $password == '12345') {
        $auth_result = "Успешный вход! Добро пожаловать, $login.";
    } else {
        $auth_result = "Ошибка: Неверный логин или пароль!";
    }
}

// ============ ЗАДАНИЕ 3: Регистрация (POST) ============
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_submit'])) {
    $reg_name = isset($_POST['reg_name']) ? trim($_POST['reg_name']) : '';
    $reg_email = isset($_POST['reg_email']) ? trim($_POST['reg_email']) : '';
    $reg_password = isset($_POST['reg_password']) ? $_POST['reg_password'] : '';
    $reg_confirm = isset($_POST['reg_confirm']) ? $_POST['reg_confirm'] : '';
    
    $errors = [];
    if (empty($reg_name)) $errors[] = "Имя обязательно";
    if (empty($reg_email)) $errors[] = "Email обязателен";
    if (!filter_var($reg_email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный формат Email";
    if (strlen($reg_password) < 4) $errors[] = "Пароль должен быть не менее 4 символов";
    if ($reg_password != $reg_confirm) $errors[] = "Пароли не совпадают";
    
    $register_result = empty($errors) 
        ? "Регистрация успешна! Добро пожаловать, $reg_name!" 
        : "Ошибки регистрации:<br>" . implode("<br>", $errors);
}

// ============ ЗАДАНИЕ 4: Заказ пиццы (POST) ============
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pizza_submit'])) {
    $pizza_size = isset($_POST['pizza_size']) ? $_POST['pizza_size'] : '';
    $toppings = isset($_POST['toppings']) ? $_POST['toppings'] : [];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $delivery = isset($_POST['delivery']) ? $_POST['delivery'] : '';
    $comment = isset($_POST['comment']) ? $_POST['comment'] : '';
    
    $prices = ['small' => 300, 'medium' => 450, 'large' => 600];
    $topping_prices = ['cheese' => 50, 'pepperoni' => 80, 'mushrooms' => 60, 'olives' => 70];
    
    $base_price = $prices[$pizza_size] * $quantity;
    $toppings_price = array_sum(array_map(fn($t) => $topping_prices[$t] ?? 0, $toppings));
    $total_price = $base_price + $toppings_price;
    
    $pizza_result = compact('pizza_size', 'toppings', 'quantity', 'delivery', 'comment', 'total_price');
}

// ============ ЗАДАНИЕ 5: Фильтрация товаров (GET) ============
$products = [
    ['id' => 1, 'name' => 'Ноутбук', 'category' => 'electronics', 'price' => 50000, 'brand' => 'Lenovo'],
    ['id' => 2, 'name' => 'Смартфон', 'category' => 'electronics', 'price' => 25000, 'brand' => 'Xiaomi'],
    ['id' => 3, 'name' => 'Наушники', 'category' => 'electronics', 'price' => 3000, 'brand' => 'JBL'],
    ['id' => 4, 'name' => 'Футболка', 'category' => 'clothing', 'price' => 1500, 'brand' => 'Nike'],
    ['id' => 5, 'name' => 'Джинсы', 'category' => 'clothing', 'price' => 3500, 'brand' => 'Levis'],
    ['id' => 6, 'name' => 'Кроссовки', 'category' => 'clothing', 'price' => 5000, 'brand' => 'Adidas'],
    ['id' => 7, 'name' => 'Книга', 'category' => 'books', 'price' => 800, 'brand' => 'Эксмо'],
    ['id' => 8, 'name' => 'Настольная игра', 'category' => 'toys', 'price' => 2000, 'brand' => 'Hasbro']
];

$filtered_products = $products;
$active_filters = [];

if (isset($_GET['task5_filter'])) {
    $category = $_GET['category'] ?? '';
    $min_price = (isset($_GET['min_price']) && $_GET['min_price'] !== '') ? (int)$_GET['min_price'] : null;
    $max_price = (isset($_GET['max_price']) && $_GET['max_price'] !== '') ? (int)$_GET['max_price'] : null;
    $search = trim($_GET['search'] ?? '');
    
    if ($category) {
        $active_filters['category'] = $category;
        $filtered_products = array_filter($filtered_products, fn($p) => $p['category'] == $category);
    }
    if ($min_price !== null) {
        $active_filters['min_price'] = $min_price;
        $filtered_products = array_filter($filtered_products, fn($p) => $p['price'] >= $min_price);
    }
    if ($max_price !== null) {
        $active_filters['max_price'] = $max_price;
        $filtered_products = array_filter($filtered_products, fn($p) => $p['price'] <= $max_price);
    }
    if ($search) {
        $active_filters['search'] = $search;
        $filtered_products = array_filter($filtered_products, fn($p) => stripos($p['name'], $search) !== false);
    }
    $filter_result = $filtered_products;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP задания</title>
    <style>
        /* Базовый сброс и шрифт */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; line-height: 1.5; padding: 20px; background: #fff; color: #000; }
        
        /* Контейнер и секции */
        .container { max-width: 900px; margin: 0 auto; }
        .task { border: 1px solid #ccc; padding: 20px; margin-bottom: 25px; }
        .task h1 { border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 15px; font-size: 1.3em; }
        
        /* Формы */
        form { margin: 15px 0; }
        .form-group { margin-bottom: 12px; }
        label { display: inline-block; min-width: 140px; margin-right: 10px; }
        input[type="text"], input[type="email"], input[type="password"], 
        input[type="number"], select, textarea {
            padding: 6px; border: 1px solid #999; width: 220px;
        }
        textarea { width: 300px; resize: vertical; }
        input[type="submit"], input[type="reset"], .reset-link {
            padding: 8px 16px; margin-right: 8px; background: #333; color: #fff;
            border: none; cursor: pointer; text-decoration: none; display: inline-block;
        }
        input[type="reset"] { background: #666; }
        
        /* Результаты и таблицы */
        .result { padding: 10px; margin-top: 15px; border-left: 4px solid #000; background: #f9f9f9; }
        .result.success { border-left-color: #28a745; background: #e8f5e9; }
        .result.error { border-left-color: #dc3545; background: #ffebee; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #333; color: #fff; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        
        /* Вспомогательные блоки */
        .info { background: #f0f0f0; padding: 10px; margin-top: 15px; font-size: 0.9em; }
        .info pre { background: #fff; padding: 8px; overflow-x: auto; }
        .order-summary { background: #f9f9f9; padding: 12px; margin-top: 15px; }
        .price-tag { font-weight: bold; }
        
        /* Адаптив */
        @media (max-width: 600px) {
            label { display: block; margin-bottom: 4px; }
            input, select, textarea { width: 100%; }
        }
    </style>
</head>
<body>
<div class="container">
    
    <!-- ЗАДАНИЕ 1: GET-запрос -->
    <div class="task">
        <h1>Задание 1. Передача данных через адресную строку (GET)</h1>
        <form method="GET" action="">
            <div class="form-group">
                <label>Имя:</label>
                <input type="text" name="task1_name" value="<?php echo htmlspecialchars($_GET['task1_name'] ?? ''); ?>" placeholder="Введите имя">
            </div>
            <div class="form-group">
                <label>Возраст:</label>
                <input type="number" name="task1_age" value="<?php echo htmlspecialchars($_GET['task1_age'] ?? ''); ?>" placeholder="Введите возраст">
            </div>
            <div class="form-group">
                <label>Город:</label>
                <input type="text" name="task1_city" value="<?php echo htmlspecialchars($_GET['task1_city'] ?? ''); ?>" placeholder="Введите город">
            </div>
            <div class="form-group">
                <input type="submit" name="task1_submit" value="Отправить запрос">
            </div>
        </form>
        <?php if ($get_result): ?>
            <div class="result success">
                <strong>Результат:</strong><br>
                Имя: <?php echo htmlspecialchars($get_result['name']); ?><br>
                Возраст: <?php echo htmlspecialchars($get_result['age']); ?><br>
                Город: <?php echo htmlspecialchars($get_result['city']); ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- ЗАДАНИЕ 2: Авторизация -->
    <div class="task">
        <h1>Задание 2. Форма авторизации (POST)</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label>Логин:</label>
                <input type="text" name="login" required placeholder="admin">
            </div>
            <div class="form-group">
                <label>Пароль:</label>
                <input type="password" name="password" required placeholder="12345">
            </div>
            <div class="form-group">
                <input type="submit" name="auth_submit" value="Войти">
            </div>
        </form>
        <?php if ($auth_result): ?>
            <div class="result <?php echo strpos($auth_result, 'Успешный') !== false ? 'success' : 'error'; ?>">
                <?php echo $auth_result; ?>
            </div>
            <div class="info">Тестовые данные: логин = <strong>admin</strong>, пароль = <strong>12345</strong></div>
        <?php endif; ?>
    </div>
    
    <!-- ЗАДАНИЕ 3: Регистрация -->
    <div class="task">
        <h1>Задание 3. Форма регистрации (POST)</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label>Имя:</label>
                <input type="text" name="reg_name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="reg_email" required>
            </div>
            <div class="form-group">
                <label>Пароль:</label>
                <input type="password" name="reg_password" required>
            </div>
            <div class="form-group">
                <label>Подтверждение:</label>
                <input type="password" name="reg_confirm" required>
            </div>
            <div class="form-group">
                <input type="submit" name="register_submit" value="Зарегистрироваться">
                <input type="reset" value="Очистить">
            </div>
        </form>
        <?php if ($register_result): ?>
            <div class="result <?php echo strpos($register_result, 'успешна') !== false ? 'success' : 'error'; ?>">
                <?php echo $register_result; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- ЗАДАНИЕ 4: Заказ пиццы -->
    <div class="task">
        <h1>Задание 4. Форма заказа пиццы</h1>
        <form method="POST" action="">
            <div class="form-group">
                <strong>Размер пиццы:</strong><br>
                <label><input type="radio" name="pizza_size" value="small" required> Маленькая (300 руб)</label><br>
                <label><input type="radio" name="pizza_size" value="medium"> Средняя (450 руб)</label><br>
                <label><input type="radio" name="pizza_size" value="large"> Большая (600 руб)</label>
            </div>
            <div class="form-group">
                <strong>Добавки:</strong><br>
                <label><input type="checkbox" name="toppings[]" value="cheese"> Сыр (+50 руб)</label><br>
                <label><input type="checkbox" name="toppings[]" value="pepperoni"> Пепперони (+80 руб)</label><br>
                <label><input type="checkbox" name="toppings[]" value="mushrooms"> Грибы (+60 руб)</label><br>
                <label><input type="checkbox" name="toppings[]" value="olives"> Оливки (+70 руб)</label>
            </div>
            <div class="form-group">
                <label>Количество:</label>
                <select name="quantity">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="form-group">
                <strong>Доставка:</strong><br>
                <label><input type="radio" name="delivery" value="pickup" required> Самовывоз</label><br>
                <label><input type="radio" name="delivery" value="courier"> Курьер (бесплатно)</label>
            </div>
            <div class="form-group">
                <label>Комментарий:</label><br>
                <textarea name="comment" rows="3" placeholder="Особые пожелания..."></textarea>
            </div>
            <div class="form-group">
                <input type="submit" name="pizza_submit" value="Заказать">
                <input type="reset" value="Очистить">
            </div>
        </form>
        <?php if ($pizza_result): ?>
            <div class="order-summary">
                <strong>Ваш заказ:</strong><br>
                Размер: <?php 
                $sizes = ['small' => 'Маленькая', 'medium' => 'Средняя', 'large' => 'Большая'];
                echo $sizes[$pizza_result['pizza_size']];
                ?><br>
                Добавки: <?php 
                $topping_names = ['cheese' => 'Сыр', 'pepperoni' => 'Пепперони', 'mushrooms' => 'Грибы', 'olives' => 'Оливки'];
                echo !empty($pizza_result['toppings']) 
                    ? implode(', ', array_map(fn($t) => $topping_names[$t], $pizza_result['toppings'])) 
                    : 'нет';
                ?><br>
                Количество: <?php echo $pizza_result['quantity']; ?><br>
                Доставка: <?php echo $pizza_result['delivery'] == 'pickup' ? 'Самовывоз' : 'Курьер'; ?><br>
                Комментарий: <?php echo htmlspecialchars($pizza_result['comment'] ?: 'нет'); ?><br>
                <span class="price-tag">Итого: <?php echo $pizza_result['total_price']; ?> руб.</span>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- ЗАДАНИЕ 5: Фильтрация -->
    <div class="task">
        <h1>Задание 5. Фильтрация товаров (GET)</h1>
        <form method="GET" action="">
            <div class="form-group">
                <label>Категория:</label>
                <select name="category">
                    <option value="">Все</option>
                    <option value="electronics" <?php echo ($_GET['category'] ?? '') == 'electronics' ? 'selected' : ''; ?>>Электроника</option>
                    <option value="clothing" <?php echo ($_GET['category'] ?? '') == 'clothing' ? 'selected' : ''; ?>>Одежда</option>
                    <option value="books" <?php echo ($_GET['category'] ?? '') == 'books' ? 'selected' : ''; ?>>Книги</option>
                    <option value="toys" <?php echo ($_GET['category'] ?? '') == 'toys' ? 'selected' : ''; ?>>Игрушки</option>
                </select>
            </div>
            <div class="form-group">
                <label>Цена от:</label>
                <input type="number" name="min_price" value="<?php echo $_GET['min_price'] ?? ''; ?>" step="100">
                <label>до:</label>
                <input type="number" name="max_price" value="<?php echo $_GET['max_price'] ?? ''; ?>" step="100">
            </div>
            <div class="form-group">
                <label>Поиск:</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" placeholder="Название товара">
            </div>
            <div class="form-group">
                <input type="submit" name="task5_filter" value="Применить фильтр">
                <a href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="reset-link">Сбросить</a>
            </div>
        </form>
        
        <?php if (isset($_GET['task5_filter'])): ?>
            <?php if (!empty($active_filters)): ?>
                <div class="info">
                    <strong>Активные фильтры:</strong><br>
                    <?php foreach ($active_filters as $key => $val): ?>
                        <?php echo ucfirst($key) . ': ' . htmlspecialchars($val) . '<br>'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($filter_result)): ?>
                <table>
                    <thead>
                        <tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Бренд</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filter_result as $p): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['name']); ?></td>
                            <td><?php echo $p['category']; ?></td>
                            <td><?php echo $p['price']; ?></td>
                            <td><?php echo htmlspecialchars($p['brand']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="result success">Найдено: <strong><?php echo count($filter_result); ?></strong></div>
            <?php else: ?>
                <div class="result error">Товаров не найдено.</div>
            <?php endif; ?>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Бренд</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo $p['category']; ?></td>
                        <td><?php echo $p['price']; ?></td>
                        <td><?php echo htmlspecialchars($p['brand']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="result success">Всего товаров: <strong><?php echo count($products); ?></strong></div>
        <?php endif; ?>
    </div>
    
    <!-- Информация о запросе -->
    <div class="info">
        <strong>Информация о запросе:</strong><br>
        Метод: <strong><?php echo $_SERVER['REQUEST_METHOD']; ?></strong><br>
        <?php if (!empty($_GET)): ?>GET: <pre><?php print_r($_GET); ?></pre><?php endif; ?>
        <?php if (!empty($_POST)): ?>POST: <pre><?php print_r($_POST); ?></pre><?php endif; ?>
    </div>
    
</div>
</body>
</html>