<?php
/**
 * Admin Settings Interface
 *
 * Allows admins to update their username and password.
 * Features consistent sidebar layout and AJAX form handling.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

// 1. Middleware & Configuration
require_once 'session_check.php';
require_once '../config.php';

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Fetch current user details mainly for username display in inputs/sidebar
$current_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Contact Pro</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        slate: { 850: '#1e293b', 900: '#0f172a' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar (Consistent with Dashboard) -->
    <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-2xl z-20">
        <div class="h-16 flex items-center px-8 border-b border-slate-800">
            <h2 class="text-xl font-bold tracking-wider">CONTACT PRO</h2>
            <?php if(defined('DEMO_MODE') && DEMO_MODE): ?>
                <span class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500 text-slate-900 uppercase tracking-wide">Demo</span>
            <?php endif; ?>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="dashboard.php" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="#" class="flex items-center px-4 py-3 bg-indigo-600 rounded-lg text-white shadow-lg transition-transform hover:translate-x-1">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Settings
            </a>
            <a href="logout.php" class="flex items-center px-4 py-3 text-red-500 hover:text-red-400 hover:bg-slate-800 rounded-lg transition-colors mt-auto">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Sign Out
            </a>
        </nav>
        
        <div class="p-6 border-t border-slate-800">
            <div class="flex items-center">
                <div class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold shadow-md">AD</div>
                <div class="ml-3">
                    <p class="text-sm font-medium"><?php echo htmlspecialchars($current_username); ?></p>
                    <p class="text-xs text-slate-500">Super User</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        
        <!-- Mobile Header -->
        <header class="md:hidden bg-slate-900 text-white p-4 flex justify-between items-center shadow-md">
            <span class="font-bold">Contact Pro</span>
            <a href="logout.php" class="text-sm text-red-400">Logout</a>
        </header>

        <div class="container mx-auto px-6 py-8">
            <h3 class="text-gray-700 text-3xl font-medium">Account Settings</h3>
            
            <div class="mt-8 space-y-8">
                
                <!-- Profile Settings -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden max-w-2xl">
                    <div class="px-8 py-6 border-b border-gray-100 bg-gray-50">
                        <h4 class="text-lg font-semibold text-gray-800">Profile Settings</h4>
                        <p class="text-sm text-gray-500 mt-1">Update your administrative identity.</p>
                    </div>
                    <form id="profileForm" class="px-8 py-8 space-y-6">
                        <input type="hidden" name="type" value="profile">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" id="username" name="username" 
                                value="<?php echo htmlspecialchars($current_username); ?>"
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                required>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                                Save Profile
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Security Settings -->
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden max-w-2xl">
                    <div class="px-8 py-6 border-b border-gray-100 bg-gray-50">
                        <h4 class="text-lg font-semibold text-gray-800">Security Settings</h4>
                        <p class="text-sm text-gray-500 mt-1">Ensure your account stays secure.</p>
                    </div>
                    <form id="securityForm" class="px-8 py-8 space-y-6">
                        <input type="hidden" name="type" value="password">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                            <input type="password" id="current_password" name="current_password" 
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                placeholder="••••••••" required>
                            <p class="text-xs text-gray-400 mt-1">Required to verify your identity.</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                                <input type="password" id="new_password" name="new_password" 
                                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                    placeholder="••••••••" required>
                            </div>
                            <div>
                                <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" 
                                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                    placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-6 rounded-lg transition-colors shadow-sm">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </main>
</div>

<script>
    // Generic Form Handler
    async function handleFormSubmit(event, formElement) {
        event.preventDefault();
        
        const btn = formElement.querySelector('button[type="submit"]');
        const originalText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Saving...';
        btn.classList.add('opacity-75');

        try {
            const formData = new FormData(formElement);
            const response = await fetch('update_settings.php', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const result = await response.json();

            if (response.ok && result.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: result.message,
                    timer: 2000,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true
                });
                
                // If profile, maybe reload to update sidebar name? Or simple logic
                if (result.type === 'profile') {
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    formElement.reset();
                }

            } else {
                throw new Error(result.message || 'Update failed.');
            }

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message
            });
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
            btn.classList.remove('opacity-75');
        }
    }

    document.getElementById('profileForm').addEventListener('submit', function(e) {
        handleFormSubmit(e, this);
    });

    document.getElementById('securityForm').addEventListener('submit', function(e) {
        handleFormSubmit(e, this);
    });
</script>

</body>
</html>
