<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;

// Обработка оформления заказа
if (isset($_POST['checkout'])) {
    // Здесь можно сохранить заказ в БД в таблицу orders
    // Для зачета достаточно показать сообщение об успехе
    unset($_SESSION['cart']);
    echo "<script>alert('Заказ успешно оформлен! Спасибо за покупку.'); window.location.href='catalog.php';</script>";
    exit;
}

// Подсчет суммы
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина StreamVibe</title>
    <style>
        body { background: #0f1014; color: white; font-family: sans-serif; padding: 20px; }
        .cart-item { display: flex; align-items: center; background: #1a1b23; padding: 15px; margin-bottom: 10px; border-radius: 8px; }
        .cart-item img { width: 60px; height: 90px; object-fit: cover; margin-right: 15px; border-radius: 4px; }
        .btn-checkout { background: #e50914; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 18px; cursor: pointer; }
        .btn-remove { background: #333; color: white; border: none; padding: 5px 10px; margin-left: auto; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Ваша корзина</h1>
    
    <?php if (empty($cart)): ?>
        <p>Корзина пуста. <a href="catalog.php" style="color:#e50914">Перейти в каталог</a></p>
    <?php else: ?>
        <form method="POST">
            <?php foreach ($cart as $id => $item): ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($item['poster']) ?>" onerror="this.src='https://via.placeholder.com/60x90'">
                    <div>
                        <h3><?= htmlspecialchars($item['title']) ?></h3>
                        <p>Цена: <?= $item['price'] ?> ₽ x <?= $item['qty'] ?> шт.</p>
                    </div>
                    <!-- Кнопка удаления (можно реализовать через отдельный скрипт) -->
                    <a href="cart_remove.php?id=<?= $id ?>" class="btn-remove">Удалить</a>
                </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 20px; text-align: right;">
                <h2>Итого: <?= $total ?> ₽</h2>
                <button type="submit" name="checkout" class="btn-checkout">Оформить заказ</button>
            </div>
        </form>
    <?php endif; ?>
</body>
</html>