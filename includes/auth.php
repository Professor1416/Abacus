<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminLogin(): void {
    if (!isAdminLoggedIn()) {
        header('Location: ' . getAdminBase() . 'login.php');
        exit;
    }
}

function getAdminBase(): string {
    // Works whether admin/ is accessed directly or via subdirectory
    return '';
}

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function sendEmail(string $to, string $subject, string $body): bool {
    $headers = "From: " . SITE_NAME . " <noreply@yourinstitute.com>\r\n";
    $headers .= "Reply-To: noreply@yourinstitute.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    return mail($to, $subject, $body, $headers);
}
?>
