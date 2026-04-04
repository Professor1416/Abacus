<?php
// ============================================================
//  ABACUS EXCELLENCE INSTITUTE — CONFIGURATION
//  Edit this file before going live. That's all you need.
// ============================================================

// ── Your receiving email (all 3 forms land here) ──
define('ADMIN_EMAIL',   'prashantdasnur11@gmail.com');        // ← CHANGE THIS

// ── Site Identity ──
define('SITE_NAME',     'Abacus Excellence Institute');
define('SITE_TAGLINE',  'Institute of Mental Mathematics');
define('SITE_URL',      'https://yourdomain.com'); // ← CHANGE THIS
define('SITE_PHONE',    '+91 98765 43210');
define('SITE_PHONE2',   '+91 87654 32109');
define('SITE_EMAIL',    'info@abacusexcellence.in');
define('SITE_ADDRESS',  '123 Education Street, Near Central Park, Nashik – 422010');
define('SITE_HOURS',    'Mon–Sat: 9 AM – 7 PM');

// ── From address used in emails sent to you ──
define('FROM_EMAIL',    'noreply@yourdomain.com'); // ← CHANGE THIS

// ── Resume upload settings (careers form) ──
define('MAX_RESUME_MB', 5);
define('UPLOAD_DIR',    __DIR__ . '/../uploads/resumes/');

// ── Centers / Branches (shown in admission form dropdown) ──
define('CENTERS', [
    'Main Branch – City Center',
    'Branch 2 – East Side',
    'Branch 3 – West Colony',
    'Online (Video Classes)',
]);
