<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html#contact', true, 303);
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$senderEmail = trim((string) ($_POST['email'] ?? ''));
$service = trim((string) ($_POST['service'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$honeypot = trim((string) ($_POST['company'] ?? ''));
$allowedServices = ['', 'Exterior Detail', 'Interior Detail', 'Full Car Detail', 'Not sure yet'];

$isValid = $name !== ''
    && strlen($name) <= 100
    && filter_var($senderEmail, FILTER_VALIDATE_EMAIL)
    && strlen($senderEmail) <= 254
    && in_array($service, $allowedServices, true)
    && $message !== ''
    && strlen($message) <= 2000
    && !preg_match('/[\r\n]/', $senderEmail)
    && $honeypot === '';

if (!$isValid) {
    header('Location: index.html?contact=error#contact', true, 303);
    exit;
}

$recipient = 'info@reviveautodetailing.je';
$subject = 'Detailing service request';
$body = "Name: {$name}\nEmail: {$senderEmail}\nService: " . ($service !== '' ? $service : 'Not specified') . "\n\nMessage:\n{$message}\n";
$headers = "MIME-Version: 1.0\r\n"
    . "Content-Type: text/plain; charset=UTF-8\r\n"
    . "Content-Transfer-Encoding: 8bit\r\n"
    . "Reply-To: {$senderEmail}";

if (mail($recipient, $subject, $body, $headers)) {
    header('Location: index.html?contact=sent#contact', true, 303);
} else {
    header('Location: index.html?contact=error#contact', true, 303);
}
exit;