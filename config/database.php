<?php
/**
 * Database Configuration - InfinityFree
 */

// InfinityFree Database Credentials
define('DB_HOST', 'sql200.infinityfree.com');
define('DB_NAME', 'if0_40961108_carenquiry'); 
define('DB_USER', 'if0_40961108');
define('DB_PASS', 'y7Qiy7NLiqT02o');

// Create connection
function getDBConnection() {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Initialize database and table
function initDatabase() {
    try {
        $conn = getDBConnection();
        
        // Create enquiries table
        $sql = "CREATE TABLE IF NOT EXISTS enquiries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(100) NOT NULL,
            address TEXT NOT NULL,
            car_types VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        $conn->exec($sql);
        return true;
    } catch(PDOException $e) {
        return false;
    }
}
?>
