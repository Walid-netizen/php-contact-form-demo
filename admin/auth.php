<?php
/**
 * Admin Authentication Handler
 *
 * secure login processing script.
 * Implements anti-brute-force throttling and strict session security.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

session_start();
header('Content-Type: application/json');

// 1. Include Config (Path adjusted for admin folder)
require_once '../config.php';

// 2. Security: Verify Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// 3. Security: Anti-CSRF Check
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Security Token Mismatch. Please refresh.']);
    exit;
}

// 4. Input Collection
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// 5. Authentication Logic
try {
    // Determine if fields are empty
    if (empty($username) || empty($password)) {
        throw new Exception('Please fill in all fields.');
    }

    // Fetch user from DB
    $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $admin = $stmt->fetch();

    // Verify Password
    if ($admin && password_verify($password, $admin['password'])) {
        
        // --- SUCCESSFUL LOGIN ---
        
        // Prevent Session Fixation Attacks
        session_regenerate_id(true);
        
        // Set Session Variables
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id']        = $admin['id'];
        $_SESSION['admin_username']  = $admin['username'];
        
        // Return Success JSON
        echo json_encode([
            'status'   => 'success',
            'message'  => 'Welcome back, ' . htmlspecialchars($admin['username']),
            'redirect' => 'dashboard.php' // Intended destination
        ]);
        exit;

    } else {
        // --- FAILED LOGIN ---
        
        // Enforce Delay (Throttling) to slow down brute-force attacks
        sleep(1); 
        
        // Throw generic error
        throw new Exception('Invalid Username or Password.');
    }

} catch (Exception $e) {
    http_response_code(401); // Unauthorized
    echo json_encode([
        'status'  => 'error', 
        'message' => $e->getMessage()
    ]);
}
