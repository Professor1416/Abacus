<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$name          = trim($_POST['name'] ?? '');
$position      = trim($_POST['position'] ?? '');
$qualification = trim($_POST['qualification'] ?? '');
$experience    = trim($_POST['experience'] ?? '');

$errors = [];
if (empty($name) || strlen($name) < 2) $errors[] = 'Full name is required.';
if (empty($qualification)) $errors[] = 'Qualification is required.';
if (empty($experience)) $errors[] = 'Experience is required.';

// File validation
if (empty($_FILES['resume']['name'])) {
    $errors[] = 'Please upload your resume (PDF only).';
} else {
    $file = $_FILES['resume'];
    $allowed_types = ['application/pdf', 'application/x-pdf'];
    $allowed_ext   = ['pdf'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $max_size = 5 * 1024 * 1024; // 5MB

    if (!in_array($ext, $allowed_ext)) {
        $errors[] = 'Only PDF files are allowed.';
    } elseif (!in_array($file['type'], $allowed_types)) {
        $errors[] = 'Invalid file type. Please upload a PDF.';
    } elseif ($file['size'] > $max_size) {
        $errors[] = 'Resume file must be under 5MB.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error. Please try again.';
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Save file
$upload_dir = dirname(__DIR__) . '/uploads/resumes/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

$filename   = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($_FILES['resume']['name']));
$file_path  = $upload_dir . $filename;
$db_path    = 'uploads/resumes/' . $filename;

if (!move_uploaded_file($_FILES['resume']['tmp_name'], $file_path)) {
    echo json_encode(['success' => false, 'message' => 'Failed to save resume. Please try again.']);
    exit;
}

try {
    $pdo  = getDB();
    $stmt = $pdo->prepare("
        INSERT INTO careers (name, qualification, experience, resume_path)
        VALUES (:name, :qualification, :experience, :resume_path)
    ");
    $stmt->execute([
        ':name'          => $name,
        ':qualification' => $qualification,
        ':experience'    => $experience,
        ':resume_path'   => $db_path,
    ]);

    // Email notification
    $subject = "New Career Application — " . $name;
    $body = "
    <html><body style='font-family:sans-serif'>
    <h2 style='color:#1a53cc'>New Career Application</h2>
    <table cellpadding='8' style='border-collapse:collapse'>
        <tr><td><strong>Name:</strong></td><td>" . htmlspecialchars($name) . "</td></tr>
        <tr><td><strong>Position:</strong></td><td>" . htmlspecialchars($position) . "</td></tr>
        <tr><td><strong>Qualification:</strong></td><td>" . htmlspecialchars($qualification) . "</td></tr>
        <tr><td><strong>Experience:</strong></td><td>" . htmlspecialchars($experience) . "</td></tr>
        <tr><td><strong>Resume:</strong></td><td>" . htmlspecialchars($db_path) . "</td></tr>
        <tr><td><strong>Submitted At:</strong></td><td>" . date('d M Y, h:i A') . "</td></tr>
    </table>
    </body></html>";
    sendEmail(ADMIN_EMAIL, $subject, $body);

    echo json_encode([
        'success' => true,
        'message' => 'Your application has been submitted successfully. Our HR team will review it and reach out within 3–5 business days. Thank you for your interest!'
    ]);
} catch (Exception $e) {
    error_log("Career Handler Error: " . $e->getMessage());
    // Clean up uploaded file on DB error
    if (file_exists($file_path)) unlink($file_path);
    echo json_encode(['success' => false, 'message' => 'Application could not be saved. Please email your resume to careers@abacusexcellence.in']);
}
?>
