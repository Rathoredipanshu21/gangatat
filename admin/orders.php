<?php
session_start();
// This path assumes the admin folder is sibling to config folder. Adjust if necessary.
// Ensure your database connection file exists and is correctly configured.
require_once '../config/db.php'; 

// --- Configuration & Utility Functions ---

/**
 * Loads environment variables from .env file into getenv().
 * Assuming .env is one directory up from admin/
 */
function load_env() {
    $path = __DIR__ . '/../.env'; 
    if (!file_exists($path)) return;

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $value = trim($value, "\"'");
            putenv("$name=$value");
        }
    }
}
load_env();

// --- Authentication Check (Placeholder) ---
// TODO: Implement proper admin session check here!

// --- Data Structures ---
$orders = [];
$error = null;
$dashboard_stats = [
    'total_revenue' => 0.00,
    'total_orders' => 0,
    'pending_orders' => 0,
    'last_order_amount' => 0.00
];

try {
    // 1. Fetch main order details, user info, and address info
    $sql = "
        SELECT 
            o.id AS order_id, o.total_amount, o.payment_id, o.status, o.created_at,
            u.id AS user_id, u.name AS user_name, u.email AS user_email, u.contact AS user_contact,
            a.address_line1, a.city, a.zip_code
        FROM 
            orders o
        JOIN 
            users u ON o.user_id = u.id
        LEFT JOIN
            shipping_addresses a ON o.address_id = a.id
        ORDER BY 
            o.created_at DESC
    ";

    $result = $conn->query($sql);

    if ($result === false) {
        throw new Exception("Database query failed: " . $conn->error);
    }

    $order_data = $result->fetch_all(MYSQLI_ASSOC);

    // 2. Fetch Order Items and Product Names (Joined with 'products' table)
    $order_ids = array_column($order_data, 'order_id');
    $order_items = [];
    if (!empty($order_ids)) {
        $ids_placeholder = implode(',', array_fill(0, count($order_ids), '?'));
        
        $item_sql = "
            SELECT 
                oi.order_id, oi.quantity, oi.price, p.name AS product_name
            FROM 
                order_items oi
            JOIN 
                products p ON oi.product_id = p.id
            WHERE 
                oi.order_id IN ($ids_placeholder)
        ";

        $item_stmt = $conn->prepare($item_sql);
        $types = str_repeat('i', count($order_ids));
        $item_stmt->bind_param($types, ...$order_ids);
        $item_stmt->execute();
        $item_result = $item_stmt->get_result();
        $items_raw = $item_result->fetch_all(MYSQLI_ASSOC);
        $item_stmt->close();

        // Organize items by order_id
        foreach ($items_raw as $item) {
            $order_items[$item['order_id']][] = $item;
        }
    }

    // 3. Merge data and calculate dashboard stats
    foreach ($order_data as $row) {
        $order_id = $row['order_id'];
        $row['items'] = $order_items[$order_id] ?? [];
        $orders[] = $row;
        
        $dashboard_stats['total_revenue'] += (float)$row['total_amount'];
        $dashboard_stats['total_orders']++;
        if (in_array(strtolower($row['status']), ['pending', 'processing', 'shipped'])) {
            $dashboard_stats['pending_orders']++;
        }
    }
    if (!empty($orders)) {
        $dashboard_stats['last_order_amount'] = (float)$orders[0]['total_amount'];
    }


} catch (Exception $e) {
    $error = "Error fetching orders: " . $e->getMessage();
    error_log("ADMIN ORDERS ERROR: " . $e->getMessage());
}

/**
 * Returns configuration for a given status, highly color-coded for clarity.
 * @param string $status
 * @return array {text, class, icon}
 */
function getStatusConfig($status) {
    $status = strtolower($status);
    $config = ['text' => ucfirst($status), 'class' => 'bg-gray-100 text-gray-800', 'icon' => 'fa-info-circle'];

    switch ($status) {
        case 'delivered':
            // Final, successful status - Strong Teal
            $config = ['text' => 'Delivered', 'class' => 'bg-teal-500 text-white hover:bg-teal-600', 'icon' => 'fa-check-circle'];
            break;
        case 'completed':
            // Completed (Payment received, but maybe not delivered yet) - Green
            $config = ['text' => 'Completed', 'class' => 'bg-green-500 text-white hover:bg-green-600', 'icon' => 'fa-check-double'];
            break;
        case 'pending':
            // Requires immediate action - Red/Orange
            $config = ['text' => 'Pending', 'class' => 'bg-red-500 text-white hover:bg-red-600', 'icon' => 'fa-hourglass-start'];
            break;
        case 'processing':
            // Order is being prepared - Blue
            $config = ['text' => 'Processing', 'class' => 'bg-blue-500 text-white hover:bg-blue-600', 'icon' => 'fa-sync-alt'];
            break;
        case 'shipped':
            // Order is out for delivery - Indigo
            $config = ['text' => 'Shipped', 'class' => 'bg-indigo-500 text-white hover:bg-indigo-600', 'icon' => 'fa-truck-fast'];
            break;
        case 'cancelled':
            // Failure/Cancelled - Gray
            $config = ['text' => 'Cancelled', 'class' => 'bg-gray-500 text-white hover:bg-gray-600', 'icon' => 'fa-times'];
            break;
    }
    return $config;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Panel | Orders & Fulfillment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --primary-color: #0d9488; } /* Teal-700 */
        body { font-family: 'Poppins', sans-serif; background-color: #f1f5f9; }
        .dashboard-stat-card { transition: transform 0.3s, box-shadow 0.3s; }
        .dashboard-stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); }
        .order-card { perspective: 1000px; }
        .order-card:hover .front-face { transform: rotateY(1deg); }
        /* Style for the modal backdrop */
        .modal-backdrop { z-index: 50; background-color: rgba(0, 0, 0, 0.8); }
        /* Custom scrollbar for item list */
        .item-list-scroll { max-height: 250px; overflow-y: auto; }
        .item-list-scroll::-webkit-scrollbar { width: 6px; }
        .item-list-scroll::-webkit-scrollbar-track { background: #e0f2f1; }
        .item-list-scroll::-webkit-scrollbar-thumb { background: #2dd4bf; border-radius: 3px; }

        /* Style for Delivered/Completed orders to look 'disabled' */
        .order-card.status-delivered {
            opacity: 0.6; /* Lower opacity for delivered/completed orders */
            background-color: #f0fdfa; /* Very light teal background */
            transition: opacity 0.5s;
        }
        .order-card.status-delivered:hover {
            opacity: 1; /* Restore opacity on hover for easy interaction */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gray-50">

    <header class="bg-teal-700 shadow-xl sticky top-0 z-20">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-white flex items-center">
                <i class="fas fa-screwdriver-wrench mr-3 text-teal-300"></i>
                Admin Order Control
            </h1>
            <button class="bg-teal-500 hover:bg-teal-400 text-white font-semibold py-2 px-4 rounded-xl transition duration-300 flex items-center shadow-md">
                <i class="fas fa-user-shield mr-2"></i> Manage Staff
            </button>
        </div>
    </header>

    <div class="container mx-auto px-6 py-10">
        <h2 class="text-4xl font-extrabold text-gray-900 mb-10" data-aos="fade-right">
            <i class="fas fa-clipboard-check text-teal-600 mr-2"></i> Current Orders Status
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            
            <div class="dashboard-stat-card bg-white p-6 rounded-2xl shadow-xl border-b-4 border-teal-500" data-aos="zoom-in" data-aos-duration="600">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                    <i class="fas fa-sack-dollar text-3xl text-teal-500"></i>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">₹<?= number_format($dashboard_stats['total_revenue'], 2) ?></p>
            </div>

            <div class="dashboard-stat-card bg-white p-6 rounded-2xl shadow-xl border-b-4 border-blue-500" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="100">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <i class="fas fa-boxes text-3xl text-blue-500"></i>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-1"><?= $dashboard_stats['total_orders'] ?></p>
            </div>

            <div class="dashboard-stat-card bg-white p-6 rounded-2xl shadow-xl border-b-4 border-red-500" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="200">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Active Shipments</p>
                    <i class="fas fa-route text-3xl text-red-500"></i>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-1"><?= $dashboard_stats['pending_orders'] ?></p>
            </div>

            <div class="dashboard-stat-card bg-white p-6 rounded-2xl shadow-xl border-b-4 border-yellow-500" data-aos="zoom-in" data-aos-duration="600" data-aos-delay="300">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Last Order Value</p>
                    <i class="fas fa-peso-sign text-3xl text-yellow-500"></i>
                </div>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">₹<?= number_format($dashboard_stats['last_order_amount'], 2) ?></p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert" data-aos="fade-in">
                <p class="font-bold">Database Error</p>
                <p><?= htmlspecialchars($error) ?></p>
            </div>
        <?php elseif (empty($orders)): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded-lg shadow-lg text-center" data-aos="zoom-in">
                <i class="fas fa-exclamation-triangle text-4xl mb-3"></i>
                <p class="font-bold text-xl">No Orders Found</p>
                <p>The orders table is currently empty. Get selling!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php $card_delay = 0; foreach ($orders as $order): 
                    $status_config = getStatusConfig($order['status']);
                    // MODIFICATION: Add class for delivered status
                    $card_status_class = (strtolower($order['status']) == 'delivered' || strtolower($order['status']) == 'completed') ? 'status-delivered' : '';
                ?>
                    <div class="order-card p-6 bg-white rounded-2xl shadow-2xl hover:shadow-teal-300/50 border-l-8 border-<?= strtolower($status_config['text']) == 'delivered' ? 'teal' : 'gray' ?>-500 relative overflow-hidden group <?= $card_status_class ?>" 
                         data-aos="fade-up" 
                         data-aos-delay="<?= $card_delay ?>"
                         data-order-id="<?= $order['order_id'] ?>"
                         data-order-items='<?= json_encode($order['items']) ?>'
                         data-current-status="<?= htmlspecialchars($order['status']) ?>">

                        <i class="fas fa-box-open text-gray-100 text-[100px] absolute -right-4 -bottom-4 rotate-12 transition-transform duration-500 opacity-80"></i>

                        <div class="front-face transition-transform duration-500 relative z-10">
                            
                            <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100">
                                <h3 class="text-xl font-extrabold text-teal-700 flex items-center">
                                    <i class="fas fa-receipt mr-2"></i>
                                    Order #<?= htmlspecialchars($order['order_id']) ?>
                                </h3>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Total Paid (INR)</p>
                                    <p class="text-2xl font-black text-gray-900">₹<?= number_format($order['total_amount'], 2) ?></p>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-user-tag text-blue-500 mr-2"></i>
                                    <div>
                                        <p class="font-semibold text-gray-800">Customer</p>
                                        <p class="text-gray-600 truncate"><?= htmlspecialchars($order['user_name']) ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-yellow-500 mr-2"></i>
                                    <div>
                                        <p class="font-semibold text-gray-800">Placed On</p>
                                        <p class="text-gray-600"><?= date('M d, Y', strtotime($order['created_at'])) ?></p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                                
                                <div class="relative inline-block text-left">
                                    <button type="button" 
                                            onclick="openStatusModal(<?= $order['order_id'] ?>, '<?= htmlspecialchars($order['status']) ?>')"
                                            class="inline-flex justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 <?= $status_config['class'] ?> text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition duration-300 status-display-btn"
                                            id="status-btn-<?= $order['order_id'] ?>">
                                        <i class="fas <?= $status_config['icon'] ?> mr-2"></i>
                                        <span><?= $status_config['text'] ?></span>
                                        <i class="fas fa-chevron-down ml-2 -mr-1 text-xs"></i>
                                    </button>
                                </div>
                                
                                <div class="space-x-2">
                                    <button onclick="openItemsModal(<?= $order['order_id'] ?>)" class="bg-gray-200 text-gray-700 hover:bg-gray-300 font-semibold py-2 px-3 rounded-lg text-sm transition duration-300">
                                        <i class="fas fa-list-ul mr-1"></i> View Items
                                    </button>
                                    <button class="bg-teal-600 text-white hover:bg-teal-700 font-semibold py-2 px-3 rounded-lg text-sm transition duration-300">
                                        <i class="fas fa-print mr-1"></i> Invoice
                                    </button>
                                </div>
                            </div>
                            
                            <div class="absolute bottom-4 left-4 p-2 bg-white/90 backdrop-blur-sm rounded-lg shadow-lg border border-teal-200 transition-opacity duration-300 opacity-0 group-hover:opacity-100 -translate-y-full hover:translate-y-0 text-xs hidden sm:block">
                                <p class="font-bold text-teal-800 flex items-center"><i class="fas fa-map-marker-alt mr-1"></i> Shipping Address</p>
                                <p class="text-gray-700"><?= htmlspecialchars($order['address_line1']) ?>, <?= htmlspecialchars($order['city']) ?> (<?= htmlspecialchars($order['zip_code']) ?>)</p>
                            </div>
                        </div>
                    </div>
                <?php $card_delay += 100; endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div id="itemsModal" class="fixed inset-0 hidden modal-backdrop items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-3xl w-11/12 md:w-2/3 lg:w-1/2 p-6">
            <div class="flex justify-between items-center pb-4 mb-4 border-b border-gray-200">
                <h3 class="text-2xl font-extrabold text-teal-700 flex items-center">
                    <i class="fas fa-shopping-basket mr-2"></i>
                    Items in Order #<span id="modalOrderId"></span>
                </h3>
                <button onclick="closeModal('itemsModal')" class="text-gray-400 hover:text-red-500 transition duration-300">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            
            <div id="modalItemsContent" class="space-y-3 item-list-scroll p-2 border rounded-lg bg-teal-50/50">
                </div>
            
            <div class="pt-4 mt-4 border-t border-gray-200 flex justify-between items-center">
                <p class="text-sm font-medium text-gray-600">Total Items: <span id="modalTotalQty" class="font-bold text-teal-700"></span></p>
                <button onclick="closeModal('itemsModal')" class="bg-teal-600 text-white hover:bg-teal-700 font-semibold py-2 px-4 rounded-lg transition duration-300">
                    Close Detail View
                </button>
            </div>
        </div>
    </div>

    <div id="statusModal" class="fixed inset-0 hidden modal-backdrop items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-3xl w-11/12 md:w-1/3 p-6">
            <div class="flex justify-between items-center pb-4 mb-4 border-b border-gray-200">
                <h3 class="text-2xl font-extrabold text-teal-700 flex items-center">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Update Status for Order #<span id="statusModalOrderId"></span>
                </h3>
                <button onclick="closeModal('statusModal')" class="text-gray-400 hover:text-red-500 transition duration-300">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            
            <div id="statusOptionsContainer" class="space-y-2">
                </div>

            <div class="pt-4 mt-4 border-t border-gray-200 flex justify-end">
                <button onclick="closeModal('statusModal')" class="bg-gray-200 text-gray-700 hover:bg-gray-300 font-semibold py-2 px-4 rounded-lg transition duration-300">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 120,
            duration: 800,
            easing: 'ease-in-out',
            once: true,
        });

        // PHP data injected into JS
        const orderData = <?= json_encode($orders) ?>;

        // --- Utility Functions ---

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        
        // Close modal if backdrop is clicked
        document.getElementById('itemsModal').addEventListener('click', (e) => {
            if (e.target.id === 'itemsModal') {
                closeModal('itemsModal');
            }
        });
        document.getElementById('statusModal').addEventListener('click', (e) => {
            if (e.target.id === 'statusModal') {
                closeModal('statusModal');
            }
        });

        // JavaScript mirror of the PHP function for status lookup
        function getStatusConfigJs(status) {
            status = status.toLowerCase();
            const configs = {
                'delivered': { text: 'Delivered', class: 'bg-teal-500 text-white hover:bg-teal-600', icon: 'fa-check-circle' },
                'completed': { text: 'Completed', class: 'bg-green-500 text-white hover:bg-green-600', icon: 'fa-check-double' },
                'pending': { text: 'Pending', class: 'bg-red-500 text-white hover:bg-red-600', icon: 'fa-hourglass-start' },
                'processing': { text: 'Processing', class: 'bg-blue-500 text-white hover:bg-blue-600', icon: 'fa-sync-alt' },
                'shipped': { text: 'Shipped', class: 'bg-indigo-500 text-white hover:bg-indigo-600', icon: 'fa-truck-fast' },
                'cancelled': { text: 'Cancelled', class: 'bg-gray-500 text-white hover:bg-gray-600', icon: 'fa-times' },
            };
            return configs[status] || { text: status, class: 'bg-gray-100 text-gray-800', icon: 'fa-info-circle' };
        }

        // --- Order Item Modal Functions ---
        
        function openItemsModal(orderId) {
            const order = orderData.find(o => o.order_id == orderId);
            if (!order) return;

            document.getElementById('modalOrderId').textContent = orderId;
            const contentDiv = document.getElementById('modalItemsContent');
            contentDiv.innerHTML = '';
            
            let totalQty = 0;
            
            order.items.forEach((item, index) => {
                totalQty += parseInt(item.quantity);
                const itemHtml = `
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm border border-teal-100" data-aos="fade-in" data-aos-delay="${index * 50}">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-box text-teal-500"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">${item.product_name || 'Product Name Missing'}</p>
                                <p class="text-xs text-gray-500">Price: ₹${parseFloat(item.price).toFixed(2)}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-teal-100 text-teal-800 text-sm font-bold rounded-full">x${item.quantity}</span>
                    </div>
                `;
                contentDiv.innerHTML += itemHtml;
            });

            document.getElementById('modalTotalQty').textContent = totalQty;
            openModal('itemsModal');
        }

        // --- Status Update Modal Functions ---

        const allStatuses = [
            'Delivered', 'Completed', 'Processing', 'Shipped', 'Pending', 'Cancelled'
        ];

        function openStatusModal(orderId, currentStatus) {
            document.getElementById('statusModalOrderId').textContent = orderId;
            const container = document.getElementById('statusOptionsContainer');
            container.innerHTML = '';

            allStatuses.forEach(status => {
                const config = getStatusConfigJs(status);
                const isCurrent = status.toLowerCase() === currentStatus.toLowerCase();
                
                const buttonHtml = `
                    <button onclick="updateOrderStatus(${orderId}, '${status}')"
                            class="w-full flex items-center justify-start px-4 py-3 rounded-lg text-sm font-medium transition duration-300 shadow-md ${isCurrent ? 'border-2 border-teal-600 ' + config.class : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}">
                        <i class="fas ${config.icon} mr-3 ${isCurrent ? 'text-white' : 'text-teal-600'}"></i>
                        <span>${config.text}</span>
                        ${isCurrent ? '<span class="ml-auto text-xs font-bold">CURRENT</span>' : ''}
                    </button>
                `;
                container.innerHTML += buttonHtml;
            });

            openModal('statusModal');
        }

        function updateOrderStatus(orderId, newStatus) {
            
            // 1. Close the modal
            closeModal('statusModal');

            // 2. Find the corresponding order card and button
            const orderCard = document.querySelector(`.order-card[data-order-id="${orderId}"]`);
            const statusButton = document.getElementById(`status-btn-${orderId}`);

            if (!statusButton) return;

            // 3. Update the button appearance
            const statusConfig = getStatusConfigJs(newStatus);
            statusButton.innerHTML = `<i class="fas ${statusConfig.icon} mr-2"></i><span>${statusConfig.text}</span><i class="fas fa-chevron-down ml-2 -mr-1 text-xs"></i>`;
            // Reapply base classes and new status class
            statusButton.className = `inline-flex justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 ${statusConfig.class} text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition duration-300 status-display-btn`;

            // 4. Update the card appearance for 'Delivered' status
            if (newStatus.toLowerCase() === 'delivered' || newStatus.toLowerCase() === 'completed') {
                orderCard.classList.add('status-delivered');
            } else {
                orderCard.classList.remove('status-delivered');
            }

            // 5. ALERT FOR DATABASE UPDATE (MOCK AJAX CALL)
            console.log(`[ACTION] Attempting to update Order ${orderId} status to: ${newStatus}`);
            alert(`Status update initiated!\nOrder ID: ${orderId}\nNew Status: ${newStatus}\n\n[TODO] Implement your backend PHP/AJAX call to update the database here.`);
        }
    </script>
</body>
</html>