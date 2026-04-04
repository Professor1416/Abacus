<?php
require_once '../includes/config.php';
require_once '../includes/mail.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// ── Collect & sanitize ──
$student_name     = trim(strip_tags($_POST['student_name']     ?? ''));
$age              = (int)($_POST['age'] ?? 0);
$parent_name      = trim(strip_tags($_POST['parent_name']      ?? ''));
$contact          = trim(strip_tags($_POST['contact']          ?? ''));
$location         = trim(strip_tags($_POST['location']         ?? ''));
$preferred_center = trim(strip_tags($_POST['preferred_center'] ?? ''));

// ── Validate ──
$errors = [];
if (strlen($student_name) < 2)                    $errors[] = 'Student name is required.';
if ($age < 4 || $age > 16)                        $errors[] = 'Please enter a valid age between 4 and 16.';
if (strlen($parent_name) < 2)                     $errors[] = 'Parent / guardian name is required.';
if (!preg_match('/^[6-9][0-9]{9}$/', $contact))   $errors[] = 'Enter a valid 10-digit Indian mobile number.';
if (empty($location))                             $errors[] = 'Location / city is required.';
if (empty($preferred_center))                     $errors[] = 'Please select a preferred centre.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ── Build & send email ──
$subject = '📋 New Admission Application — ' . $student_name;

$body = mail_template(
    'New Admission Application',
    '#1a53cc',
    [
        'Student Name'     => $student_name,
        'Age'              => $age . ' years',
        'Parent / Guardian'=> $parent_name,
        'Mobile Number'    => $contact,
        'Location'         => $location,
        'Preferred Centre' => $preferred_center,
        'Submitted At'     => date('d M Y, h:i A'),
    ]
);

$sent = send_mail($subject, $body, $contact . ' <' . $parent_name . '>');

if ($sent) {
    echo json_encode([
        'success' => true,
        'message' => 'Your application has been received! Our admissions team will call you within 24 hours to confirm the batch. Welcome to ' . SITE_NAME . '!'
    ]);
} else {
    // mail() returned false — log it and tell the user to call
    error_log('[Abacus] Admission email failed for: ' . $student_name . ' | ' . date('c'));
    echo json_encode([
        'success' => false,
        'message' => 'We received your details but could not send a confirmation email. Please call us at ' . SITE_PHONE . ' to confirm.'
    ]);
}
?>
