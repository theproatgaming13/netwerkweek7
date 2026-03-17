<?php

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

$to = 'jouw.naam@student.gc-webhosting.nl';

// Email settings
$subject = 'New Contact Form Submission';
$body = "Name: $name\nEmail: $email\nMessage: $message";

$headers = 'From: noreply@student.gc-webhosting.nl';

// vervang student voor je eigen naam.
$headers .= "\r\nReply-To: $email";

// Send email
if (@mail($to, $subject, $body, $headers)) {
    echo 'Email sent successfully!';
} else {
    echo 'Failed to send email.';
}