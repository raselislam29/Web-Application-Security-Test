<?php
/**
 * Database Configuration
 * Update these values according to your MySQL setup
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'security_test_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Update with your MySQL password

/**
 * Get database connection (PDO)
 * Used by secure implementations
 */
function getSecureConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

/**
 * Get database connection (MySQLi)
 * Used by vulnerable implementations (intentionally insecure)
 */
function getVulnerableConnection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
}
?>
