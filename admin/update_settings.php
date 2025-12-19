<?php
/**
 * Settings Update Handler
 *
 * secure processor for updating admin details.
 * Performs current password verification before allowing changes.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

session_start();
header('Content-Type: application/json');

require_once '../config.php';

// 1. Auth & CSRF Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF Token']);
    exit;
}

$id = $_SESSION['admin_id'];
$type = $_POST['type'] ?? '';

// Check Demo Mode
if (defined('DEMO_MODE') && DEMO_MODE) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Profile updates are disabled in Demo Mode.']);
    exit;
}


try {
    if ($type === 'profile') {
        // --- Profile Update ---
        $username = trim($_POST['username'] ?? '');
        
        if (empty($username) || strlen($username) < 3) {
            throw new Exception('Username must be at least 3 characters.');
        }

        $stmt = $pdo->prepare("UPDATE admins SET username = :username WHERE id = :id");
        $stmt->execute([':username' => $username, ':id' => $id]);
        
        // Update Session
        $_SESSION['admin_username'] = $username;

        echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.', 'type' => 'profile']);

    } elseif ($type === 'password') {
        // --- Password Update ---
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($current) || empty($new) || empty($confirm)) {
            throw new Exception('All password fields are required.');
        }

        if ($new !== $confirm) {
            throw new Exception('New passwords do not match.');
        }

        if (strlen($new) < 6) {
            throw new Exception('New password must be at least 6 characters.');
        }

        // Verify Current Password
        $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();

        if (!$data || !password_verify($current, $data['password'])) {
            throw new Exception('Incorrect current password.');
        }

        // Hash and Update
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = :password WHERE id = :id");
        $stmt->execute([':password' => $hash, ':id' => $id]);

        echo json_encode(['status' => 'success', 'message' => 'Password updated successfully.', 'type' => 'password']);

    } else {
        throw new Exception('Invalid update type.');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
