<?php
require_once '../includes/config.php';
require_once '../includes/mail.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// ── Collect & sanitize ──
$name    = trim(strip_tags($_POST['name']    ?? ''));
$email   = trim(strip_tags($_POST['email']   ?? ''));
$phone   = trim(strip_tags($_POST['phone']   ?? ''));   // optional field
$message = trim(strip_tags($_POST['message'] ?? ''));

// ── Validate ──
$errors = [];
if (strlen($name) < 2)                          $errors[] = 'Your name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (strlen($message) < 10)                      $errors[] = 'Message must be at least 10 characters.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ── Build & send email ──
$subject = '✉️ New Contact Message — ' . $name;

$rows = [
    'Name'    => $name,
    'Email'   => $email,
    'Message' => $message,
];
if ($phone) $rows['Phone'] = $phone;

$body = mail_template('New Contact Message', '#0a1f44', $rows);

$sent = send_mail($subject, $body, $name . ' <' . $email . '>');

if ($sent) {
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for reaching out, ' . htmlspecialchars($name) . '! We have received your message and will respond within 24 hours.'
    ]);
} else {
    error_log('[Abacus] Contact email failed for: ' . $email . ' | ' . date('c'));
    echo json_encode([
        'success' => false,
        'message' => 'Your message could not be sent right now. Please call us at ' . SITE_PHONE . ' or email us at ' . SITE_EMAIL . '.'
    ]);
}
?>
