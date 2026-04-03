<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// Sanitize & validate
$student_name     = trim($_POST['student_name'] ?? '');
$age              = (int)($_POST['age'] ?? 0);
$parent_name      = trim($_POST['parent_name'] ?? '');
$contact          = trim($_POST['contact'] ?? '');
$location         = trim($_POST['location'] ?? '');
$preferred_center = trim($_POST['preferred_center'] ?? '');

$errors = [];
if (empty($student_name) || strlen($student_name) < 2) $errors[] = 'Student name is required.';
if ($age < 4 || $age > 16) $errors[] = 'Please enter a valid age (4–16).';
if (empty($parent_name) || strlen($parent_name) < 2) $errors[] = 'Parent name is required.';
if (!preg_match('/^[0-9]{10}$/', $contact)) $errors[] = 'Please enter a valid 10-digit contact number.';
if (empty($location)) $errors[] = 'Location is required.';
if (empty($preferred_center)) $errors[] = 'Please select a preferred center.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO admissions (student_name, age, parent_name, contact, location, preferred_center)
        VALUES (:student_name, :age, :parent_name, :contact, :location, :preferred_center)
    ");
    $stmt->execute([
        ':student_name'     => $student_name,
        ':age'              => $age,
        ':parent_name'      => $parent_name,
        ':contact'          => $contact,
        ':location'         => $location,
        ':preferred_center' => $preferred_center,
    ]);

    // Email notification
    $subject = "New Admission Application — " . $student_name;
    $body = "
    <html><body style='font-family:sans-serif'>
    <h2 style='color:#1a53cc'>New Admission Application</h2>
    <table cellpadding='8' style='border-collapse:collapse;width:100%'>
        <tr><td><strong>Student Name:</strong></td><td>" . htmlspecialchars($student_name) . "</td></tr>
        <tr><td><strong>Age:</strong></td><td>" . $age . "</td></tr>
        <tr><td><strong>Parent Name:</strong></td><td>" . htmlspecialchars($parent_name) . "</td></tr>
        <tr><td><strong>Contact:</strong></td><td>" . htmlspecialchars($contact) . "</td></tr>
        <tr><td><strong>Location:</strong></td><td>" . htmlspecialchars($location) . "</td></tr>
        <tr><td><strong>Preferred Center:</strong></td><td>" . htmlspecialchars($preferred_center) . "</td></tr>
        <tr><td><strong>Submitted At:</strong></td><td>" . date('d M Y, h:i A') . "</td></tr>
    </table>
    </body></html>";
    sendEmail(ADMIN_EMAIL, $subject, $body);

    echo json_encode([
        'success' => true,
        'message' => 'Your application has been received! Our team will contact you within 24 hours to confirm your child\'s batch. Welcome to Abacus Excellence!'
    ]);
} catch (Exception $e) {
    error_log("Admission Handler Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'We could not process your application right now. Please call us directly at +91 98765 43210.']);
}
?>
