<?php
require_once '../includes/config.php';
require_once '../includes/mail.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// ── Collect & sanitize ──
$name          = trim(strip_tags($_POST['name']          ?? ''));
$position      = trim(strip_tags($_POST['position']      ?? ''));
$qualification = trim(strip_tags($_POST['qualification'] ?? ''));
$experience    = trim(strip_tags($_POST['experience']    ?? ''));
$email         = trim(strip_tags($_POST['email']         ?? ''));
$phone         = trim(strip_tags($_POST['phone']         ?? ''));

// ── Validate fields ──
$errors = [];
if (strlen($name) < 2)                          $errors[] = 'Full name is required.';
if (strlen($qualification) < 2)                 $errors[] = 'Qualification is required.';
if (strlen($experience) < 2)                    $errors[] = 'Experience detail is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';

// ── Validate resume upload ──
$resume_info = '';
if (empty($_FILES['resume']['name'])) {
    $errors[] = 'Please upload your resume (PDF only).';
} else {
    $file     = $_FILES['resume'];
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $max_bytes = MAX_RESUME_MB * 1024 * 1024;

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error. Please try again.';
    } elseif ($ext !== 'pdf') {
        $errors[] = 'Only PDF files are accepted.';
    } elseif ($file['size'] > $max_bytes) {
        $errors[] = 'Resume must be under ' . MAX_RESUME_MB . 'MB.';
    } elseif (!in_array(mime_content_type($file['tmp_name']), ['application/pdf', 'application/x-pdf'])) {
        $errors[] = 'The uploaded file does not appear to be a valid PDF.';
    }
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ── Save resume ──
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

$safe_name  = preg_replace('/[^a-zA-Z0-9_.-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
$filename   = date('Ymd_His') . '_' . $safe_name . '.pdf';
$full_path  = UPLOAD_DIR . $filename;
$public_url = SITE_URL . '/uploads/resumes/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $full_path)) {
    echo json_encode(['success' => false, 'message' => 'Could not save your resume. Please email it directly to ' . SITE_EMAIL . '.']);
    exit;
}

// ── Build & send email ──
$subject = '💼 New Career Application — ' . $name . ($position ? ' (' . $position . ')' : '');

$rows = [
    'Applicant Name'  => $name,
    'Position Applied'=> $position ?: '(Not specified)',
    'Email'           => $email,
    'Phone'           => $phone ?: '(Not provided)',
    'Qualification'   => $qualification,
    'Experience'      => $experience,
    'Resume File'     => $filename,
    'Submitted At'    => date('d M Y, h:i A'),
];

$body = mail_template('New Career Application', '#ea580c', $rows);

// Append a download note
$body = str_replace('</body>', "
  <table width='100%' cellpadding='0' cellspacing='0'>
    <tr><td style='padding:0 32px 24px'>
      <div style='background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:14px 18px;font-size:0.85rem;color:#1e40af'>
        <strong>Resume saved at:</strong><br>
        <span style='word-break:break-all'>{$public_url}</span>
      </div>
    </td></tr>
  </table>
</body>", $body);

$sent = send_mail($subject, $body, $name . ' <' . $email . '>');

if ($sent) {
    echo json_encode([
        'success' => true,
        'message' => 'Your application has been submitted successfully! Our HR team will review it and reach out within 3–5 business days. Thank you for your interest in joining ' . SITE_NAME . '.'
    ]);
} else {
    error_log('[Abacus] Career email failed for: ' . $name . ' | ' . date('c'));
    // Resume is saved even if email fails
    echo json_encode([
        'success' => true,
        'message' => 'Your application has been saved. We will review it and be in touch within 3–5 business days.'
    ]);
}
?>
