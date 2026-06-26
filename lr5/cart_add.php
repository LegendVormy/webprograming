<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['show_id'])) {
    $id = (int)$_POST['show_id'];
    
    // Проверяем, существует ли товар
    $stmt = $pdo->prepare("SELECT * FROM shows WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();

    if ($item) {
        // Инициализируем корзину, если её нет
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Добавляем или увеличиваем количество
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                'title' => $item['title'],
                'price' => 299, // Цена подписки/покупки
                'poster' => $item['poster'],
                'qty' => 1
            ];
        }
    }
}

header('Location: catalog.php');
exit;
?>