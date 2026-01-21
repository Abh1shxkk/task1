<?php
session_start();
require_once '../config/database.php';

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Initialize database
initDatabase();

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("DELETE FROM enquiries WHERE id = :id");
        $stmt->bindParam(':id', $_GET['delete'], PDO::PARAM_INT);
        $stmt->execute();
        header('Location: dashboard.php?deleted=1');
        exit;
    } catch (PDOException $e) {
        $error = "Error deleting record";
    }
}

// Fetch all enquiries
$enquiries = [];
$stats = ['total' => 0, 'hatchback' => 0, 'sedan' => 0, 'suv' => 0];

try {
    $conn = getDBConnection();
    
    // Get all enquiries
    $stmt = $conn->query("SELECT * FROM enquiries ORDER BY created_at DESC");
    $enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate stats
    $stats['total'] = count($enquiries);
    foreach ($enquiries as $enq) {
        if (stripos($enq['car_types'], 'Hatchback') !== false) $stats['hatchback']++;
        if (stripos($enq['car_types'], 'Sedan') !== false) $stats['sedan']++;
        if (stripos($enq['car_types'], 'SUV') !== false) $stats['suv']++;
    }
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CarDekho</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cd-orange': '#FF6B35',
                        'cd-orange-dark': '#E85A2B',
                        'cd-dark': '#1A1A2E',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #FF6B35 0%, #E85A2B 100%); }
        .hero-gradient { background: linear-gradient(180deg, #1A1A2E 0%, #16213E 100%); }
        .card-shadow { box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); }
        .table-row:hover { background-color: #FFF5F2; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="hero-gradient shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 gradient-bg rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-white">Car<span class="text-cd-orange">Dekho</span></span>
                    <span class="bg-cd-orange/20 text-cd-orange text-xs font-semibold px-3 py-1 rounded-full ml-3">ADMIN</span>
                </div>

                <!-- User Info & Logout -->
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300 text-sm hidden sm:block">Welcome, <strong class="text-white"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
                    <a href="logout.php" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg font-medium transition flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Title -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-cd-dark">Dashboard</h1>
                <p class="text-gray-500 mt-1">Manage customer enquiries</p>
            </div>
            <a href="../index.php" target="_blank" class="mt-4 md:mt-0 inline-flex items-center space-x-2 text-cd-orange hover:text-cd-orange-dark font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>View Website</span>
            </a>
        </div>

        <!-- Success Message -->
        <?php if (isset($_GET['deleted'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Enquiry deleted successfully!
        </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-8">
            <!-- Total Enquiries -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Enquiries</p>
                        <p class="text-3xl font-bold text-cd-dark mt-1"><?php echo $stats['total']; ?></p>
                    </div>
                    <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Hatchback -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Hatchback</p>
                        <p class="text-3xl font-bold text-blue-600 mt-1"><?php echo $stats['hatchback']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Sedan -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Sedan</p>
                        <p class="text-3xl font-bold text-purple-600 mt-1"><?php echo $stats['sedan']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- SUV -->
            <div class="bg-white rounded-2xl p-6 card-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">SUV</p>
                        <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $stats['suv']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enquiries Table -->
        <div class="bg-white rounded-2xl card-shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-xl font-bold text-cd-dark">All Enquiries</h2>
                <span class="bg-cd-orange/10 text-cd-orange text-sm font-semibold px-3 py-1 rounded-full">
                    <?php echo $stats['total']; ?> Records
                </span>
            </div>

            <?php if (empty($enquiries)): ?>
            <div class="p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-600">No enquiries yet</h3>
                <p class="text-gray-400 mt-1">Customer enquiries will appear here</p>
            </div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Car Types</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($enquiries as $index => $enquiry): ?>
                        <tr class="table-row transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-gray-400"><?php echo $index + 1; ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 gradient-bg rounded-full flex items-center justify-center text-white font-bold text-sm">
                                        <?php echo strtoupper(substr($enquiry['name'], 0, 1)); ?>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-semibold text-cd-dark"><?php echo htmlspecialchars($enquiry['name']); ?></p>
                                        <p class="text-sm text-gray-500 truncate max-w-xs"><?php echo htmlspecialchars($enquiry['address']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-cd-dark"><?php echo htmlspecialchars($enquiry['phone']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($enquiry['email']); ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    <?php 
                                    $types = explode(', ', $enquiry['car_types']);
                                    foreach ($types as $type): 
                                        $colors = [
                                            'Hatchback' => 'bg-blue-100 text-blue-700',
                                            'Sedan' => 'bg-purple-100 text-purple-700',
                                            'SUV' => 'bg-green-100 text-green-700'
                                        ];
                                        $colorClass = $colors[trim($type)] ?? 'bg-gray-100 text-gray-700';
                                    ?>
                                    <span class="<?php echo $colorClass; ?> text-xs font-semibold px-2 py-1 rounded-full">
                                        <?php echo htmlspecialchars(trim($type)); ?>
                                    </span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-gray-600"><?php echo date('d M Y', strtotime($enquiry['created_at'])); ?></p>
                                <p class="text-xs text-gray-400"><?php echo date('h:i A', strtotime($enquiry['created_at'])); ?></p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="viewEnquiry(<?php echo htmlspecialchars(json_encode($enquiry)); ?>)" 
                                        class="text-cd-orange hover:text-cd-orange-dark font-medium text-sm mr-3">
                                    View
                                </button>
                                <button onclick="confirmDelete(<?php echo $enquiry['id']; ?>)" 
                                        class="text-red-500 hover:text-red-700 font-medium text-sm">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- View Modal -->
    <div id="viewModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-8 relative">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <h3 class="text-xl font-bold text-cd-dark mb-6">Enquiry Details</h3>
            <div id="modalContent" class="space-y-4">
                <!-- Content will be injected here -->
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-8 text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-cd-dark mb-2">Delete Enquiry?</h3>
            <p class="text-gray-500 mb-6">This action cannot be undone.</p>
            <div class="flex space-x-3">
                <button onclick="closeDeleteModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 rounded-xl font-semibold transition">
                    Cancel
                </button>
                <a id="deleteLink" href="#" class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-semibold transition inline-block">
                    Delete
                </a>
            </div>
        </div>
    </div>

    <script>
        function viewEnquiry(data) {
            const modal = document.getElementById('viewModal');
            const content = document.getElementById('modalContent');
            
            content.innerHTML = `
                <div class="flex items-center space-x-3 pb-4 border-b">
                    <div class="w-14 h-14 gradient-bg rounded-full flex items-center justify-center text-white font-bold text-xl">
                        ${data.name.charAt(0).toUpperCase()}
                    </div>
                    <div>
                        <h4 class="font-bold text-lg text-cd-dark">${data.name}</h4>
                        <p class="text-sm text-gray-500">Submitted on ${new Date(data.created_at).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' })}</p>
                    </div>
                </div>
                <div class="grid gap-4">
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">Phone Number</p>
                        <p class="text-cd-dark font-medium">${data.phone}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">Email Address</p>
                        <p class="text-cd-dark font-medium">${data.email}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">Address</p>
                        <p class="text-cd-dark font-medium">${data.address}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">Interested In</p>
                        <div class="flex flex-wrap gap-2 mt-1">
                            ${data.car_types.split(', ').map(type => {
                                const colors = {
                                    'Hatchback': 'bg-blue-100 text-blue-700',
                                    'Sedan': 'bg-purple-100 text-purple-700',
                                    'SUV': 'bg-green-100 text-green-700'
                                };
                                return `<span class="${colors[type.trim()] || 'bg-gray-100 text-gray-700'} text-sm font-semibold px-3 py-1 rounded-full">${type.trim()}</span>`;
                            }).join('')}
                        </div>
                    </div>
                </div>
            `;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('viewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function confirmDelete(id) {
            const modal = document.getElementById('deleteModal');
            document.getElementById('deleteLink').href = `dashboard.php?delete=${id}`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close modals on outside click
        document.getElementById('viewModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
</body>
</html>
