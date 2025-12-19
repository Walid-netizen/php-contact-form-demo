<?php
/**
 * Database Configuration & Security Settings
 *
 * This file handles the database connection using PDO with the highest security standards.
 * SQL Injection protection, error handling, and UTF-8 enforcement are strictly implemented.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

// Database credentials
$host = 'localhost';
$db   = 'contact_system_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Demo Mode Configuration
define('DEMO_MODE', true); // Set to true for marketplace demo version


// Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// PDO Options for Security and Production Integrity
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,          // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,                // Fetch associative arrays by default
    PDO::ATTR_EMULATE_PREPARES   => false,                           // Disable emulation for real prepared statements (Security Critical)
    PDO::ATTR_STRINGIFY_FETCHES  => false,                           // Ensure correct data types are returned
];

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Production Error Handling Strategy
    
    // 1. Define log file path
    $log_dir = __DIR__ . '/error_logs';
    $log_file = $log_dir . '/db_errors.log';

    // 2. Create error logs directory if not exists
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    // 3. Log the actual error to a secure file for the developer only.
    $log_message = '[' . date('Y-m-d H:i:s') . '] DB Connection Error: ' . $e->getMessage() . PHP_EOL;
    error_log($log_message, 3, $log_file);

    // 4. Display a generic, safe message to the user to prevent information leakage.
    http_response_code(500);
    die('<h1>Service Unavailable</h1><p>Our contact system is currently experiencing technical issues. administrators have been notified.</p>');
}
