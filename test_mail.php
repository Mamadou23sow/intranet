<?php
require __DIR__ . '/vendor/autoload.php';
$mailConfig = include __DIR__ . '/includes/mail_config.php';

$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $mailConfig['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $mailConfig['username'];
    $mail->Password = $mailConfig['password'];
    $mail->SMTPSecure = $mailConfig['secure'];
    $mail->Port = $mailConfig['port'];

    $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);
    $mail->addAddress('ton_email@gmail.com');
    $mail->Subject = "TEST SMTP";
    $mail->Body = "Le SMTP fonctionne !";

    $mail->send();
    echo "OK : email envoyé ✔";
} catch (Exception $e) {
    echo "Erreur SMTP : " . $mail->ErrorInfo;
}
