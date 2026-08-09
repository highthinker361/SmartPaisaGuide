<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}

function clean_header_value(string $value): string {
    return str_replace(["\r", "\n"], '', trim($value));
}

$name = trim($_POST['Name'] ?? '');
$email = clean_header_value($_POST['Email'] ?? '');
$subject = trim($_POST['Subject'] ?? '');
$message = trim($_POST['Message'] ?? '');

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    header('Location: contact.html?sent=0');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: contact.html?sent=0');
    exit;
}

/* Keep the subject safe for mail headers. */
$subject = clean_header_value($subject);
$subject = preg_replace('/[\r\n]+/', ' ', $subject) ?? 'Website Contact Form';

$to = 'contact@smartpaisaguide.in';
$mailSubject = 'Smart Paisa Guide Contact: ' . $subject;

$body = "New message received from Smart Paisa Guide contact form.\n\n";
$body .= "Name: " . $name . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Subject: " . $subject . "\n\n";
$body .= "Message:\n" . $message . "\n";

$headers = [];
$headers[] = 'From: Smart Paisa Guide <contact@smartpaisaguide.in>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

$sent = mail(
    $to,
    $mailSubject,
    $body,
    implode("\r\n", $headers)
);

header('Location: contact.html?sent=' . ($sent ? '1' : '0'));
exit;
?>
