<?php
/**
 * Contact Pro - Premium Contact Form
 *
 * A high-end, secure contact form with modern UI and UX.
 *
 * @package    ContactPro
 * @version    1.0
 * @author     walid
 * @copyright  2024 Premium Contact Systems
 * @license    Commercial
 */

session_start();

// Generate CSRF Token for security
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Contact Pro</title>
    
    <!-- Tailwind CSS (CDN for standalone usage) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#4F46E5', // Indigo 600
                        primaryHover: '#4338CA', // Indigo 700
                    }
                }
            }
        }
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: #F3F4F6; /* Gray 100 */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen px-4 py-8">

    <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden transform transition-all hover:shadow-2xl duration-300">
        
        <!-- Header -->
        <div class="bg-primary px-8 py-6 text-center">
            <h1 class="text-white text-3xl font-bold tracking-tight">Get in Touch</h1>
            <p class="text-indigo-100 mt-2 text-sm">We'd love to hear from you. Fill out the form below.</p>
        </div>

        <!-- Form -->
        <form id="contactForm" class="px-8 py-8 space-y-6" novalidate>
            
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="name" name="name" 
                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200"
                    placeholder="John Doe" required>
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" id="email" name="email" 
                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200"
                    placeholder="john@example.com" required>
            </div>

            <!-- Subject -->
            <div>
                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                <input type="text" id="subject" name="subject" 
                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200"
                    placeholder="How can we help?" required>
            </div>

            <!-- Message -->
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea id="message" name="message" rows="4" 
                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 resize-none"
                    placeholder="Write your message here..." required></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="submitBtn" 
                class="w-full flex justify-center items-center bg-primary hover:bg-primaryHover text-white font-semibold py-3.5 px-6 rounded-lg shadow-md transition-all duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                
                <span id="btnText">Send Message</span>
                
                <!-- Loading Spinner (Hidden by default) -->
                <svg id="btnSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
        
        <!-- Footer -->
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-400">&copy; <?php echo date('Y'); ?> Contact Pro. All rights reserved.</p>
        </div>
    </div>

    <!-- Logic -->
    <script>
        document.getElementById('contactForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            // 1. Basic Client-Side Validation
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // 2. Setting Loading State
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            btnText.textContent = 'Sending...';
            btnSpinner.classList.remove('hidden');

            try {
                // 3. Data Preparation
                const formData = new FormData(form);

                // 4. Secure Fetch Request
                const response = await fetch('send.php', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                // 5. Handling Response
                if (response.ok && result.status === 'success') {
                    // Success Alert
                    Swal.fire({
                        icon: 'success',
                        title: 'Message Sent!',
                        text: result.message,
                        confirmButtonColor: '#4F46E5',
                        background: '#fff',
                        iconColor: '#4F46E5' // Primary brand color
                    });
                    
                    form.reset(); // Clear form
                } else {
                    throw new Error(result.message || 'Something went wrong.');
                }

            } catch (error) {
                // Error Alert
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: error.message,
                    confirmButtonColor: '#EF4444', // Red-500
                });
            } finally {
                // 6. Reset Loading State
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                btnText.textContent = 'Send Message';
                btnSpinner.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
