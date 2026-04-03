# Abacus Excellence Institute — Website
## Deployment Guide

---

### Tech Stack
- **Backend**: PHP 8.0+
- **Database**: MySQL 5.7+ / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (vanilla)
- **Fonts**: Google Fonts (Playfair Display + DM Sans)
- **Icons**: Font Awesome 6

---

### Step-by-Step Deployment

#### 1. Upload Files
Upload the entire `/abacus` folder to your server's `public_html` or `www` root.

#### 2. Database Setup
```bash
mysql -u your_db_user -p < setup.sql
```
Or import `setup.sql` via phpMyAdmin.

#### 3. Configure Database & Email
Edit `/includes/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'abacus_institute');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
define('ADMIN_EMAIL', 'your@email.com');
define('SITE_URL', 'https://yourdomain.com');
```

#### 4. Set Folder Permissions
```bash
chmod 755 uploads/
chmod 755 uploads/resumes/
```

#### 5. Admin Login
- URL: `https://yourdomain.com/admin/login.php`
- Default email: `admin@institute.com`
- Default password: `Admin@1234`
- **CHANGE THIS PASSWORD IMMEDIATELY** after first login.

#### 6. Change Admin Password
Go to your database via phpMyAdmin and run:
```sql
UPDATE admin_users
SET password_hash = '$2y$12$YOUR_NEW_BCRYPT_HASH'
WHERE email = 'admin@institute.com';
```
Generate a bcrypt hash at: https://bcrypt-generator.com

---

### File Structure
```
/abacus
├── index.php           → Home page
├── about.php           → About Us
├── courses.php         → All 8 course levels
├── faculty.php         → Faculty profiles
├── gallery.php         → Photo gallery with filter
├── testimonials.php    → Parent testimonials
├── careers.php         → Job listings + application form
├── admission.php       → Admission form
├── contact.php         → Contact form + map
├── setup.sql           → Database creation script
├── .htaccess           → Security + performance
├── /includes
│   ├── db.php          → Database connection + config
│   ├── auth.php        → Session + helper functions
│   ├── header.php      → Shared navigation header
│   └── footer.php      → Shared footer
├── /handlers
│   ├── admission.php   → Admission AJAX handler
│   ├── career.php      → Career AJAX handler (with PDF upload)
│   └── contact.php     → Contact AJAX handler
├── /admin
│   ├── login.php       → Admin authentication
│   ├── dashboard.php   → Summary + recent entries
│   ├── admissions.php  → Full admission management + CSV export
│   ├── careers.php     → Career application management
│   ├── messages.php    → Message inbox with read/reply/delete
│   └── logout.php      → Session destroy
├── /assets
│   ├── css/main.css    → Public site design system
│   ├── css/admin.css   → Admin panel styles
│   └── js/main.js      → Navbar, animations, AJAX
└── /uploads
    └── resumes/        → Uploaded PDF resumes (secured)
```

---

### Customization Checklist
- [ ] Replace phone numbers in `header.php` and `footer.php`
- [ ] Replace email in `db.php` (ADMIN_EMAIL)
- [ ] Replace address in `footer.php` and `contact.php`
- [ ] Add real faculty photos in `assets/images/faculty/`
- [ ] Add real gallery photos in `assets/images/gallery/`
- [ ] Add your Google Maps embed code in `contact.php`
- [ ] Uncomment HTTPS redirect in `.htaccess` after setting up SSL
- [ ] Update branch/center names in `admission.php`
- [ ] Add your Google Analytics or tracking code in `includes/header.php`

---

### Security Notes
- All form inputs use prepared statements (PDO) — SQL injection protected
- Passwords hashed with `password_hash()` / `password_verify()` (bcrypt)
- Resume uploads restricted to PDF only, with type + size validation
- `uploads/` folder protected by `.htaccess` — no PHP execution allowed
- Session-based admin authentication with session regeneration on login
- Admin panel returns 302 redirect if not authenticated (not a 403 error)

---

### Email Configuration
The site uses PHP's built-in `mail()` function. On shared hosting this usually works out of the box. For production reliability, replace `sendEmail()` in `includes/auth.php` with PHPMailer + SMTP:

```bash
composer require phpmailer/phpmailer
```

---

### Future Expansion (Already Planned)
The modular structure supports:
- Student login portal
- Online fee payment
- Course progress tracking
- Video lesson access
- Certificate generation system

No rewrite needed — just add new modules.
