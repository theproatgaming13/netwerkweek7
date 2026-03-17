<?php

require __DIR__ . '/vendor/autoload.php';

$configFile = __DIR__ . '/mail_config.php';
if (!file_exists($configFile)) {
    echo 'Serverconfig ontbreekt. Kopieer mail_config.example.php naar mail_config.php.';
    exit;
}

$mailConfig = require $configFile;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Ongeldig verzoek.';
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    echo 'Vul alle velden in.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Vul een geldig e-mailadres in.';
    exit;
}

$email = str_replace(["\r", "\n"], '', $email);

$to = $mailConfig['to'] ?? '';

// Email settings
$subject = 'New Contact Form Submission';
$body = "Name: $name\nEmail: $email\nMessage: $message";

// Mailtrap SMTP settings
$smtpHost = $mailConfig['smtp']['host'] ?? '';
$smtpPort = (int) ($mailConfig['smtp']['port'] ?? 0);
$smtpUsername = $mailConfig['smtp']['username'] ?? '';
$smtpPassword = $mailConfig['smtp']['password'] ?? '';

if ($to === '' || $smtpHost === '' || $smtpPort <= 0 || $smtpUsername === '' || $smtpPassword === '') {
    echo 'Mailconfig is niet volledig ingevuld.';
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    $mail->Port = $smtpPort;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom('noreply@student.gc-webhosting.nl', 'Contactformulier');
    $mail->addAddress($to);
    $mail->addReplyTo($email, $name);

    $mail->Subject = $subject;
    $mail->Body = $body;

    $mail->send();
    echo 'Email sent successfully!';
} catch (Exception $e) {
    echo 'Failed to send email.';
}