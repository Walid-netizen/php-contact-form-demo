<?php
/**
 * Admin Session Middleware
 *
 * Include this at the TOP of every protected admin page.
 * It enforces strict access control.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Not logged in? Redirect to login page
    header('Location: login.php');
    exit;
}
