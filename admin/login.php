<?php
/**
 * Admin Login Interface
 *
 * Professional, dark-themed login page for the admin panel.
 * Includes CSRF protection and JS-driven secure authentication.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2025 Premium Contact Systems
 * @license    Commercial
 */

session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php'); // Will be created later
    exit;
}

// Generate CSRF Token for login form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Contact Pro</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind Config for Professional Slate Theme -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        slate: {
                            850: '#1e293b', // Custom dark background
                            900: '#0f172a', // Darker background
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen px-4">

    <div class="w-full max-w-md bg-slate-800 rounded-xl shadow-2xl border border-slate-700 overflow-hidden">
        
        <!-- Header -->
        <div class="p-8 text-center border-b border-slate-700">
            <h1 class="text-white text-2xl font-bold tracking-wide">Admin Portal</h1>
            <p class="text-slate-400 text-sm mt-2">Secure Access Only</p>
        </div>

        <!-- Login Form -->
        <form id="loginForm" class="p-8 space-y-6">
            
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-slate-300 mb-2">Username</label>
                <input type="text" id="username" name="username" 
                    class="w-full px-4 py-3 rounded-lg bg-slate-900 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                    placeholder="Enter your username" required>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <input type="password" id="password" name="password" 
                    class="w-full px-4 py-3 rounded-lg bg-slate-900 border border-slate-600 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                    placeholder="••••••••" required>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submitBtn" 
                class="w-full flex justify-center items-center bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-lg transition-all duration-200 shadow-lg hover:shadow-indigo-500/30">
                
                <span id="btnText">Sign In</span>
                
                <!-- Spinner -->
                <svg id="btnSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
        
        <div class="px-8 pb-6 text-center">
            <p class="text-xs text-slate-500">Locked by Secure Authentication System v1.0</p>
        </div>
    </div>

    <!-- Logic -->
    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            // Loading State
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            btnText.textContent = 'Verifying...';
            btnSpinner.classList.remove('hidden');

            try {
                const formData = new FormData(form);

                const response = await fetch('auth.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json();

                if (response.ok && result.status === 'success') {
                    // Success
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                        background: '#1e293b',
                        color: '#fff',
                        iconColor: '#4ade80',
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    Toast.fire({ icon: 'success', title: 'Login Successful' });
                    
                    setTimeout(() => {
                        window.location.href = result.redirect || 'dashboard.php';
                    }, 1500);

                } else {
                    throw new Error(result.message || 'Authentication failed.');
                }

            } catch (error) {
                // Error Alert
                Swal.fire({
                    icon: 'error',
                    title: 'Access Denied',
                    text: error.message,
                    confirmButtonColor: '#4f46e5',
                    background: '#1e293b',
                    color: '#fff'
                });
                
                // Reset State
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                btnText.textContent = 'Sign In';
                btnSpinner.classList.add('hidden');
                document.getElementById('password').value = ''; // Clear password
            }
        });
    </script>
</body>
</html>
