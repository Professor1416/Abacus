<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if (empty($name) || strlen($name) < 2)        $errors[] = 'Name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (empty($message) || strlen($message) < 10)  $errors[] = 'Message must be at least 10 characters.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, message)
        VALUES (:name, :email, :message)
    ");
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':message' => $message,
    ]);

    $subject = "New Contact Message from " . $name;
    $body = "
    <html><body style='font-family:sans-serif'>
    <h2 style='color:#1a53cc'>New Contact Message</h2>
    <table cellpadding='8'>
        <tr><td><strong>Name:</strong></td><td>" . htmlspecialchars($name) . "</td></tr>
        <tr><td><strong>Email:</strong></td><td>" . htmlspecialchars($email) . "</td></tr>
        <tr><td><strong>Message:</strong></td><td>" . nl2br(htmlspecialchars($message)) . "</td></tr>
        <tr><td><strong>Received At:</strong></td><td>" . date('d M Y, h:i A') . "</td></tr>
    </table>
    </body></html>";
    sendEmail(ADMIN_EMAIL, $subject, $body);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you for reaching out! We have received your message and will respond within 24 hours.'
    ]);
} catch (Exception $e) {
    error_log("Contact Handler Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Could not send your message. Please call us directly.']);
}
?>
