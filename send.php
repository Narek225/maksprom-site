<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Подключаем PHPMailer из текущего расположения
require 'PHPMailer-6.10.0/src/PHPMailer.php';
require 'PHPMailer-6.10.0/src/SMTP.php';
require 'PHPMailer-6.10.0/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST["phone"]));
    $message = strip_tags(trim($_POST["message"]));

    $mail = new PHPMailer(true);

    try {
        // Настройки SMTP для Mail.ru
        $mail->isSMTP();
        $mail->Host = 'smtp.mail.ru';
        $mail->SMTPAuth = true;
        $mail->Username = 'CERGEI_IVANOV2588@mail.ru';
        $mail->Password = 'kIS8ot8xSrCLQed0Xme8';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // От кого и кому
        $mail->setFrom('CERGEI_IVANOV2588@mail.ru', 'MaksProm Site');
        $mail->addAddress('texno-plastik@yandex.ru');

        // Тема и тело письма
        $mail->Subject = 'Новая заявка с сайта MaksProm';
        $mail->Body    = "Имя: $name\nEmail: $email\nТелефон: $phone\nСообщение: $message";

        $mail->send();
        echo '<p class="success">Сообщение отправлено!</p>';
    } catch (Exception $e) {
        echo '<p class="error">Сообщение не отправлено. Ошибка: ' . $mail->ErrorInfo . '</p>';
    }
} else {
    echo '<p class="error">Неверный метод запроса.</p>';
}
?>
