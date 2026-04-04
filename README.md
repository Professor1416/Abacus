# Abacus Excellence Institute — Website
### Frontend-Only Build | PHP + Email | No Database Required

---

---

## File Structure

```
/
├── index.php               Home page
├── about.php               About Us
├── courses.php             All 8 course levels + FAQ accordion
├── faculty.php             Trainer profiles
├── gallery.php             Filterable photo gallery
├── testimonials.php        Parent testimonials (12)
├── admission.php           Admission form → your email
├── contact.php             Contact form → your email
├── careers.php             Job listings + application form → your email
├── .htaccess               Security + performance
│
├── /includes
│   ├── config.php          ← THE ONLY FILE YOU NEED TO EDIT
│   ├── header.php          Shared navigation
│   ├── footer.php          Shared footer
│   └── mail.php            Email engine (HTML template)
│
├── /handlers
│   ├── admission.php       Processes admission form
│   ├── contact.php         Processes contact form
│   └── career.php          Processes career form + saves PDF
│
├── /assets
│   ├── css/main.css        Full design system
│   └── js/main.js          Navbar, animations, AJAX forms
│
└── /uploads
    └── resumes/            PDF resumes saved here
        └── .htaccess       Blocks PHP execution in this folder
```

---

## Deployment — 3 Steps

### Step 1 — Upload files
Upload the entire project folder to your server's `public_html` or `www` root.

### Step 2 — Set your email (the only required change)
Open `includes/config.php` and update:

```php
define('ADMIN_EMAIL', 'your@email.com');   // ← All form submissions land here
define('SITE_URL',    'https://yourdomain.com');
define('FROM_EMAIL',  'noreply@yourdomain.com');
```

You can also update your phone number, address, and branch names in that same file.
Every page on the site pulls from `config.php` — you never need to touch individual pages.

### Step 3 — Set folder permissions
```bash
chmod 755 uploads/
chmod 755 uploads/resumes/
```

That's it. Your site is live.

---

## How the Forms Work

| Form       | What happens on submit                                      |
|------------|-------------------------------------------------------------|
| Admission  | Validates → sends formatted HTML email to ADMIN_EMAIL       |
| Contact    | Validates → sends email, Reply-To set to visitor's email    |
| Careers    | Validates → saves PDF to `/uploads/resumes/` → sends email with file details |

All three use AJAX — no page reload, instant feedback to the visitor.

---

## Adding Your Photos

**Faculty photos** — place in `assets/images/faculty/`
Name them to match the trainer name exactly, e.g.:
- `mrs.-priya-sharma.jpg`
- `mr.-rajesh-kulkarni.jpg`

If a photo is missing, the trainer's initials show as a coloured avatar automatically.

**Gallery photos** — place in `assets/images/gallery/`
Name them `gallery-1.jpg` through `gallery-12.jpg`.
They replace the emoji placeholders automatically.

---

## Enabling HTTPS (Live Server)

In `.htaccess`, uncomment these two lines:

```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## Customisation Reference

| What to change          | Where                          |
|-------------------------|--------------------------------|
| Admin email             | `includes/config.php`          |
| Phone / address         | `includes/config.php`          |
| Branch / centre names   | `includes/config.php`          |
| Site name & tagline     | `includes/config.php`          |
| Social media links      | `includes/footer.php`          |
| Faculty profiles        | `faculty.php`                  |
| Testimonials            | `testimonials.php`             |
| Job listings            | `careers.php`                  |
| Course descriptions     | `courses.php`                  |
| Google Maps embed       | `contact.php` (marked clearly) |
| Nav links               | `includes/header.php`          |

---

## Upgrading to SMTP Email (Recommended for Production)

PHP's `mail()` works on most shared hosts. For better deliverability on VPS or cloud:

```bash
composer require phpmailer/phpmailer
```

Then replace `send_mail()` in `includes/mail.php` with PHPMailer + your SMTP credentials (Gmail, SendGrid, Mailgun, etc.).

---

## Future Expansion

The structure is deliberately modular. When you are ready to add:
- **Student portal / LMS** — add a `/portal/` directory
- **Database / admin panel** — the existing handlers can write to MySQL with a `getDB()` addition
- **Online payments** — add a Razorpay or PayU handler in `/handlers/`

No existing files need to be rewritten.
