<?php
// reviews.php

$filename = 'reviews.txt';
$reviews = [];

// 1. Чтение данных из файла
if (file_exists($filename) && filesize($filename) > 0) {
    $content = file_get_contents($filename);
    // Разбиваем содержимое по двойному переносу строки (так мы будем разделять отзывы)
    $blocks = explode("\n\n", trim($content));
    
    foreach ($blocks as $block) {
        if (!empty($block)) {
            $lines = explode("\n", $block);
            if (count($lines) >= 3) {
                $reviews[] = [
                    'name' => htmlspecialchars($lines[0]),
                    'date' => htmlspecialchars($lines[1]),
                    'text' => htmlspecialchars($lines[2])
                ];
            }
        }
    }
    // Переворачиваем массив, чтобы новые отзывы были сверху
    $reviews = array_reverse($reviews);
}

// 2. Обработка отправки формы
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['guest_name'] ?? '');
    $text = trim($_POST['guest_text'] ?? '');

    if (!empty($name) && !empty($text)) {
        $date = date('d.m.Y H:i');
        
        // Формируем запись для файла
        $entry = "$name\n$date\n$text\n\n";
        
        // Записываем в файл (FILE_APPEND добавляет в конец, LOCK_EX блокирует файл на время записи)
        file_put_contents($filename, $entry, FILE_APPEND | LOCK_EX);
        
        // Перезагружаем страницу, чтобы избежать повторной отправки при обновлении
        header("Location: index.php#guestbook");
        exit;
    }
}
?>