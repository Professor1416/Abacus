<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'abacus_institute');
define('DB_USER', 'root');         // Change to your DB username
define('DB_PASS', '');             // Change to your DB password
define('DB_CHARSET', 'utf8mb4');

// Admin Email
define('ADMIN_EMAIL', 'prashantdasnur11@gmail.com');  // Change to your admin email
define('SITE_NAME', 'Abacus Excellence Institute');
define('SITE_URL', 'http://localhost/abacus');      // Change to your domain

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("DB Connection Error: " . $e->getMessage());
            die(json_encode(['error' => 'Database connection failed. Please try again later.']));
        }
    }
    return $pdo;
}
?>
