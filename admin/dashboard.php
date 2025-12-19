<?php
/**
 * Admin Dashboard
 *
 * The central command center for the Contact Pro system.
 * Features a high-end UI, secure logic, and real-time data management.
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

// 2. Action Logic

// Logic: Mark as Read (AJAX)
if (isset($_GET['mark_read'])) {
    if (defined('DEMO_MODE') && DEMO_MODE) {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'This feature is disabled in Demo Mode.']);
            exit;
        }
    }

    $id = filter_var($_GET['mark_read'], FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("UPDATE messages SET status = 'read' WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        // Return JSON if requested via AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success']);
            exit;
        }
        
        // Fallback redirect
        header('Location: dashboard.php');
        exit;
    }
}

// Logic: Delete Message
if (isset($_GET['delete'])) {
    if (defined('DEMO_MODE') && DEMO_MODE) {
       header('Location: dashboard.php?demo_error=1');
       exit; 
    }

    $id = filter_var($_GET['delete'], FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        header('Location: dashboard.php?deleted=true');
        exit;
    }
}

// 3. Data Fetching

// Stats
$stats = [
    'total'   => 0,
    'unread'  => 0,
    'resolved'=> 0
];

try {
    // Stats Query
    $stmt = $pdo->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread,
        SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as resolved
        FROM messages");
    $result = $stmt->fetch();
    
    $stats['total']    = $result['total'] ?? 0;
    $stats['unread']   = $result['unread'] ?? 0;
    $stats['resolved'] = $result['resolved'] ?? 0;

    // Messages Query (Latest 10)
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 10");
    $messages = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// Helper: Initials Avatar
function getInitials($name) {
    $words = explode(" ", $name);
    $initials = "";
    foreach ($words as $w) {
        $initials .= mb_substr($w, 0, 1);
    }
    return mb_strtoupper(mb_substr($initials, 0, 2));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Contact Pro</title>
    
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
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-2xl z-20">
        <div class="h-16 flex items-center px-8 border-b border-slate-800">
            <h2 class="text-xl font-bold tracking-wider">CONTACT PRO</h2>
            <?php if(defined('DEMO_MODE') && DEMO_MODE): ?>
                <span class="ml-2 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500 text-slate-900 uppercase tracking-wide">Demo</span>
            <?php endif; ?>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="dashboard.php" class="flex items-center px-4 py-3 bg-indigo-600 rounded-lg text-white shadow-lg transition-transform hover:translate-x-1">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>
            <a href="settings.php" class="flex items-center px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition-colors">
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
                <div class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold shadow-md">
                    <?php echo isset($_SESSION['admin_username']) ? getInitials($_SESSION['admin_username']) : 'AD'; ?>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></p>
                    <p class="text-xs text-slate-500">Super User</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
        
        <!-- Mobile Header -->
        <header class="md:hidden bg-slate-900 text-white p-4 flex justify-between items-center shadow-md">
            <span class="font-bold">Contact Pro 
            <?php if(defined('DEMO_MODE') && DEMO_MODE): ?>
                <span class="ml-1 text-xs text-amber-400">(Demo)</span>
            <?php endif; ?>
            </span>
            <a href="logout.php" class="text-sm text-red-400">Logout</a>
        </header>

        <div class="container mx-auto px-6 py-8">
            
            <h3 class="text-gray-700 text-3xl font-medium">Dashboard Overview</h3>
            
            <!-- Stats Cards -->
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                <!-- Card 1 -->
                <div class="glass-card rounded-xl p-6 shadow-sm border border-gray-100 flex items-center transform hover:-translate-y-1 transition duration-300">
                    <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="mx-5">
                        <h4 class="text-2xl font-bold text-gray-800"><?php echo intval($stats['total']); ?></h4>
                        <div class="text-gray-500 text-sm font-medium">Total Inquiries</div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="glass-card rounded-xl p-6 shadow-sm border border-gray-100 flex items-center transform hover:-translate-y-1 transition duration-300">
                    <div class="p-3 rounded-full bg-amber-100 text-amber-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="mx-5">
                        <h4 class="text-2xl font-bold text-gray-800"><?php echo intval($stats['unread']); ?></h4>
                        <div class="text-gray-500 text-sm font-medium">Pending Action</div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="glass-card rounded-xl p-6 shadow-sm border border-gray-100 flex items-center transform hover:-translate-y-1 transition duration-300">
                    <div class="p-3 rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="mx-5">
                        <h4 class="text-2xl font-bold text-gray-800"><?php echo intval($stats['resolved']); ?></h4>
                        <div class="text-gray-500 text-sm font-medium">Resolved</div>
                    </div>
                </div>
            </div>

            <!-- Data Grid -->
            <div class="mt-12">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-semibold text-gray-700">Recent Messages</h4>
                    <span class="text-sm text-gray-500">Showing last 10 entries</span>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <?php if (count($messages) > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full whitespace-nowrap">
                                <thead class="bg-gray-50 border-b border-gray-100 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                    <tr>
                                        <th class="px-6 py-4">Sender</th>
                                        <th class="px-6 py-4">Subject</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4">Date</th>
                                        <th class="px-6 py-4 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php foreach($messages as $msg): ?>
                                    <tr class="hover:bg-gray-50 transition-colors group" id="row-<?php echo $msg['id']; ?>">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm ring-2 ring-white">
                                                    <?php echo getInitials($msg['name']); ?>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 group-hover:text-indigo-600 transition-colors"><?php echo htmlspecialchars($msg['name']); ?></div>
                                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($msg['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 max-w-xs truncate"><?php echo htmlspecialchars($msg['subject']); ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php 
                                            // Badges
                                            $badgeClass = 'bg-gray-100 text-gray-800';
                                            if($msg['status'] === 'unread') $badgeClass = 'bg-red-50 text-red-700 ring-1 ring-red-600/20';
                                            if($msg['status'] === 'read') $badgeClass = 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20';
                                            ?>
                                            <span id="badgetext-<?php echo $msg['id']; ?>" class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium <?php echo $badgeClass; ?> capitalize transition-all">
                                                <?php echo $msg['status']; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-500">
                                                <?php echo date('M d, Y', strtotime($msg['created_at'])); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            <button 
                                                onclick='viewMessage(<?php echo json_encode([
                                                    "id" => $msg["id"], 
                                                    "name" => htmlspecialchars($msg["name"]), 
                                                    "email" => htmlspecialchars($msg["email"]), 
                                                    "subject" => htmlspecialchars($msg["subject"]), 
                                                    "created_at" => date("M d, Y, g:i a", strtotime($msg["created_at"])), 
                                                    "message" => htmlspecialchars($msg["message"])
                                                ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                                class="text-indigo-600 hover:text-indigo-900 mr-4 transition-colors font-semibold">View</button>
                                            <a href="#" onclick="confirmDelete(<?php echo $msg['id']; ?>)" class="text-red-500 hover:text-red-700 transition-colors">Delete</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- Empty State -->
                        <div class="p-16 text-center">
                            <div class="mx-auto h-24 w-24 text-gray-200 mb-4">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">No messages found</h3>
                            <p class="mt-1 text-sm text-gray-500">Your inbox is completely empty.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal (Hidden) -->
<div id="viewModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
        <!-- Modal Panel -->
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
            <div class="bg-white px-8 py-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 rounded-full bg-indigo-100 flex items-center justify-center">
                            <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="ml-5 w-full">
                        <h3 class="text-xl font-bold text-gray-900 mb-1" id="modal-subject">Subject</h3>
                        <div class="text-sm text-gray-500 space-y-1">
                            <p>From: <span id="modal-name" class="font-medium text-gray-900"></span></p>
                            <p>Email: <a href="#" id="modal-email-link" class="text-indigo-600 hover:underline"><span id="modal-email"></span></a></p>
                            <p class="text-xs text-gray-400" id="modal-date"></p>
                        </div>
                        <hr class="my-4 border-gray-100">
                        <div class="prose prose-sm max-w-none text-gray-600 bg-gray-50 p-4 rounded-lg border border-gray-100" id="modal-body"></div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-8 py-4 sm:flex sm:flex-row-reverse border-t border-gray-100">
                <a id="modal-reply-btn" href="#" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                    Reply
                </a>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors" onclick="closeModal()">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const IS_DEMO = <?php echo (defined('DEMO_MODE') && DEMO_MODE) ? 'true' : 'false'; ?>;

    // Interaction Logic
    
    // Check for success flag in URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('deleted')) {
        const url = new URL(window.location);
        url.searchParams.delete('deleted');
        window.history.replaceState({}, '', url);
        
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: 'Message has been removed.',
            timer: 2000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    }

    if (urlParams.has('demo_error')) {
        const url = new URL(window.location);
        url.searchParams.delete('demo_error');
        window.history.replaceState({}, '', url);
        
        Swal.fire({
            icon: 'warning',
            title: 'Demo Mode',
            text: 'Data modification is disabled in this demo.',
            confirmButtonColor: '#f59e0b'
        });
    }

    // Modal Functions
    async function viewMessage(msg) {
        document.getElementById('modal-subject').innerText = msg.subject;
        document.getElementById('modal-name').innerText    = msg.name;
        document.getElementById('modal-email').innerText   = msg.email;
        document.getElementById('modal-email-link').href   = "mailto:" + msg.email;
        document.getElementById('modal-date').innerText    = msg.created_at;
        document.getElementById('modal-body').innerText    = msg.message;
        document.getElementById('modal-reply-btn').href    = "mailto:" + msg.email + "?subject=Re: " + encodeURIComponent(msg.subject);
        
        document.getElementById('viewModal').classList.remove('hidden');

        // Update Read Status via AJAX
        try {
            await fetch('?mark_read=' + msg.id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            
            // UI Update: Change badge to 'read' immediately
            const badge = document.getElementById('badgetext-' + msg.id);
            if(badge) {
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20 capitalize transition-all';
                badge.innerText = 'read';
            }
        } catch (e) {
            console.error('Failed to update status', e);
        }
    }

    function closeModal() {
        document.getElementById('viewModal').classList.add('hidden');
        // Refresh page to update counters if needed, or leave as is for smoother UX
        // window.location.reload(); 
    }

    // Delete Confirmation
    function confirmDelete(id) {
        if (IS_DEMO) {
            Swal.fire({
                icon: 'warning',
                title: 'Demo Mode',
                text: 'You cannot delete messages in the demo version.',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }

        Swal.fire({
            title: 'Delete Message?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, delete it',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-xl'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?delete=' + id;
            }
        })
    }
</script>

</body>
</html>
