<?php
/**
 * Contact Form Processor - Backend Logic
 *
 * Handles form submissions securely with CSRF validation, input sanitization,
 * and database storage using PDO prepared statements.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

// 1. Initialization
session_start();
header('Content-Type: application/json'); // Always return JSON

// Include secure database connection
require_once 'config.php';

// 2. Request Method Validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// 3. CSRF Security Check
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403); // Forbidden
    echo json_encode(['status' => 'error', 'message' => 'Security token mismatch. Refresh the page.']);
    exit;
}

try {
    // 4. Input Sanitization & Collection
    // Using strip_tags + htmlspecialchars for maximum XSS prevention
    $name    = isset($_POST['name']) ? htmlspecialchars(strip_tags(trim($_POST['name'])), ENT_QUOTES, 'UTF-8') : '';
    $email   = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars(strip_tags(trim($_POST['subject'])), ENT_QUOTES, 'UTF-8') : '';
    $message = isset($_POST['message']) ? htmlspecialchars(strip_tags(trim($_POST['message'])), ENT_QUOTES, 'UTF-8') : '';

    // 5. Strict Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required.';
    } elseif (strlen($name) > 100) {
        $errors[] = 'Name must be under 100 characters.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if (empty($subject)) {
        $errors[] = 'Subject is required.';
    } elseif (strlen($subject) > 255) {
        $errors[] = 'Subject must be under 255 characters.';
    }

    if (empty($message)) {
        $errors[] = 'Message cannot be empty.';
    }

    // If there are validation errors, stop and return them
    if (!empty($errors)) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => implode(' ', $errors)]);
        exit;
    }

    // 6. Database Insertion (PDO Prepared Statement for SQL Injection Prevention)
    // $pdo is available from config.php
    
    $sql = "INSERT INTO messages (name, email, subject, message, created_at) 
            VALUES (:name, :email, :subject, :message, NOW())";
    
    $stmt = $pdo->prepare($sql);
    
    // Binding parameters ensures the data is treated as literal values, not executable code
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);

    // 7. Success Response
    http_response_code(200);
    echo json_encode([
        'status'  => 'success',
        'message' => 'Thank you! Your message has been sent successfully.'
    ]);

} catch (PDOException $e) {
    // Log the error internally (already handled in config.php logic mostly, but good to catch fetch/execute errors here too)
    error_log('[' . date('Y-m-d H:i:s') . '] Insert Error: ' . $e->getMessage() . PHP_EOL, 3, __DIR__ . '/error_logs/db_errors.log');

    // Generic user error
    http_response_code(500);
    echo json_encode([
        'status'  => 'error', 
        'message' => 'A server error occurred. Please try again later.'
    ]);
} catch (Exception $e) {
    // Catch other general exceptions
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'An unexpected error occurred.'
    ]);
}
