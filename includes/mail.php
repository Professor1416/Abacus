<?php
// ============================================================
//  MAIL HELPER
//  Sends a nicely formatted HTML email to ADMIN_EMAIL.
//  Uses PHP's built-in mail() — works on all shared hosting.
//  To switch to SMTP/PHPMailer, replace send_mail() below.
// ============================================================

function send_mail(string $subject, string $html_body, string $reply_to = ''): bool {
    $to      = ADMIN_EMAIL;
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . SITE_NAME . ' <' . FROM_EMAIL . '>';
    if ($reply_to) {
        $headers[] = 'Reply-To: ' . $reply_to;
    }
    return mail($to, $subject, $html_body, implode("\r\n", $headers));
}

function mail_template(string $title, string $color, array $rows): string {
    $rows_html = '';
    foreach ($rows as $label => $value) {
        $rows_html .= "
        <tr>
          <td style='padding:10px 16px;font-weight:600;color:#374151;background:#f9fafb;
                     border-bottom:1px solid #e5e7eb;white-space:nowrap;width:160px'>{$label}</td>
          <td style='padding:10px 16px;color:#1f2937;border-bottom:1px solid #e5e7eb'>" . nl2br(htmlspecialchars($value)) . "</td>
        </tr>";
    }
    return "
<!DOCTYPE html>
<html lang='en'>
<head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f3f4f6;font-family:sans-serif'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f3f4f6;padding:32px 0'>
    <tr><td align='center'>
      <table width='560' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.1)'>
        <!-- Header -->
        <tr>
          <td style='background:{$color};padding:28px 32px'>
            <div style='font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;color:rgba(255,255,255,.7);margin-bottom:6px'>
              " . SITE_NAME . "
            </div>
            <div style='font-size:1.4rem;font-weight:700;color:#ffffff'>{$title}</div>
          </td>
        </tr>
        <!-- Body -->
        <tr>
          <td style='padding:24px 32px 8px'>
            <table width='100%' cellpadding='0' cellspacing='0' style='border:1px solid #e5e7eb;border-radius:8px;overflow:hidden'>
              {$rows_html}
            </table>
          </td>
        </tr>
        <!-- Footer -->
        <tr>
          <td style='padding:20px 32px 28px;font-size:0.78rem;color:#9ca3af'>
            Received at " . date('d M Y, h:i A') . " &nbsp;·&nbsp; " . SITE_NAME . "
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>";
}
