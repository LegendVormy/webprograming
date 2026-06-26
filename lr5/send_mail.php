<?php
// 1. Подключаем библиотеку (убедитесь, что папка phpmailer лежит рядом с этим файлом)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

// 2. НАСТРОЙКИ ПОЧТЫ (Заполните своими данными)
$my_email = 'dgfxggdghhcgkjfwzgjkfdgjgd@gmail.com'; // Ваш Gmail
$my_pass  = '';                  // Ваш App Password (16 символов)

// 3. Обработка формы
if (isset($_POST['send_btn'])) {
    
    // Получаем данные из формы
    $name = htmlspecialchars($_POST['user_name']);
    $client_email = htmlspecialchars($_POST['user_email']);
    $msg = htmlspecialchars($_POST['user_message']);

    try {
        $mail = new PHPMailer(true);

        // Настройки сервера (Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $my_email;   // Логин
        $mail->Password   = $my_pass;    // Пароль приложения
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // От кого и кому
        $mail->setFrom($my_email, 'StreamVibe Support'); // ОТПРАВИТЕЛЬ (Обязательно ваш Gmail!)
        $mail->addAddress($my_email, 'Admin');           // ПОЛУЧАТЕЛЬ (Письмо придет ВАМ на почту)
        $mail->addReplyTo($client_email, $name);         // КНОПКА "ОТВЕТИТЬ" будет вести на почту клиента

        // Содержание письма
        $mail->Subject = "Новая заявка от: $name";
        $mail->Body    = "Имя клиента: $name\nEmail клиента: $client_email\n\nСообщение:\n$msg";

        // Отправка
        $mail->send();
        
        echo "<script>alert('Успешно! Мы получили ваше сообщение.'); window.location.href='index.html';</script>";

    } catch (Exception $e) {
        // Если ошибка - показываем её текст
        echo "<script>alert('Ошибка отправки: " . $mail->ErrorInfo . "'); window.history.back();</script>";
    }

} else {
    // Если кто-то просто открыл этот файл в браузере
    header('Location: index.html');
    exit;
}
?>