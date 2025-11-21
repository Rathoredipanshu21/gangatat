<?php
session_start();
require_once 'config/db.php'; // Include the database configuration

// --- 1. MANDATORY AUTHENTICATION CHECK ---
// If the user isn't logged in, redirect them to login before processing the cart.
if (!isset($_SESSION['user_id'])) {
    // Check if there is local cart data to migrate first
    if (!empty($_POST['client_cart'])) {
         $_SESSION['pre_login_cart'] = json_decode($_POST['client_cart'], true);
    }
    $_SESSION['error_message'] = "Please log in to view and manage your cart. Your temporary cart data is saved.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']); // Clear messages after display

// Helper to sanitize and validate input
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

// --- 2. Cart Synchronization (Migrate local/pre-login cart to persistent $_SESSION['cart']) ---
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check for client-side cart data submission (from products.php/product-details.php before login)
$cart_to_migrate = [];
if (isset($_POST['client_cart'])) {
    $cart_to_migrate = json_decode($_POST['client_cart'], true);
} elseif (isset($_SESSION['pre_login_cart'])) {
    $cart_to_migrate = $_SESSION['pre_login_cart'];
    unset($_SESSION['pre_login_cart']);
}

if (!empty($cart_to_migrate) && is_array($cart_to_migrate)) {
    $migration_needed = false;
    foreach ($cart_to_migrate as $product_id) {
        $product_id = (int)$product_id;
        if ($product_id > 0) {
            $found = false;
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['product_id'] === $product_id) {
                    $_SESSION['cart'][$key]['qty']++;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = ['product_id' => $product_id, 'qty' => 1];
            }
            $migration_needed = true;
        }
    }
    if ($migration_needed) {
        echo "<script>localStorage.setItem('cart', '[]'); if (window.updateCartCount) window.updateCartCount();</script>";
        $success_message = "Your shopping cart was successfully loaded! Please review the items below.";
    }
}


// --- 3. Cart Management Actions (Update/Remove) ---
if (isset($_POST['update_qty']) && isset($_POST['cart_index']) && isset($_POST['qty'])) {
    $cart_index = (int)$_POST['cart_index']; // Index in the $_SESSION['cart'] array
    $qty = (int)$_POST['qty'];

    if ($qty > 0) {
        if (isset($_SESSION['cart'][$cart_index])) {
            $_SESSION['cart'][$cart_index]['qty'] = $qty;
            $_SESSION['success_message'] = "Cart quantity updated successfully!";
        } else {
             $_SESSION['error_message'] = "Error: Invalid cart item selected.";
        }
    } else {
        // Remove item if quantity is zero
        if (isset($_SESSION['cart'][$cart_index])) {
            array_splice($_SESSION['cart'], $cart_index, 1); // Remove the item
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            $_SESSION['success_message'] = "Product removed from cart successfully!";
        }
    }
    header("Location: cart.php"); // PRG pattern
    exit();
}

// --- 4. Address Management (No Checkout logic here) ---
// Fetch User's Saved Addresses
$addresses = [];
$default_address_id = 0;
$stmt = $conn->prepare("SELECT id, address_line1, address_line2, city, state, zip_code, is_default FROM shipping_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $addresses[] = $row;
    if ($row['is_default']) {
        $default_address_id = $row['id'];
    }
}
if ($default_address_id === 0 && !empty($addresses)) {
    $default_address_id = $addresses[0]['id'];
}
$stmt->close();

// --- 5. Data Fetching (Final Cart Items) ---

// Get all product IDs needed from the session cart
$session_product_ids = array_column($_SESSION['cart'] ?? [], 'product_id');

$cart_products_data = [];
if (!empty($session_product_ids)) {
    // Use unique IDs to query the database efficiently
    $unique_product_ids = array_unique($session_product_ids);
    $in_clause = implode(',', array_fill(0, count($unique_product_ids), '?'));
    $types = str_repeat('i', count($unique_product_ids));

    $stmt = $conn->prepare("SELECT id, name, price, image1 FROM products WHERE id IN ($in_clause)");
    $stmt->bind_param($types, ...$unique_product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $cart_products_data[$row['id']] = $row;
    }
    $stmt->close();
}

// Map database data back to session cart structure with quantities
$final_cart_items = [];
$cart_total = 0;
foreach ($_SESSION['cart'] ?? [] as $index => $item) {
    $product_id = $item['product_id'];
    if (isset($cart_products_data[$product_id])) {
        $product = $cart_products_data[$product_id];
        $qty = $item['qty'];
        $item_subtotal = $product['price'] * $qty;
        $cart_total += $item_subtotal;

        $final_cart_items[] = [
            'cart_index' => $index, // Key for updating/removing from session cart
            'product_id' => $product_id,
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image1'],
            'qty' => $qty,
            'subtotal' => $item_subtotal,
        ];
    }
}

// Store necessary data in session for payment.php
$_SESSION['checkout_data'] = [
    'cart_items' => $final_cart_items,
    'cart_total' => $cart_total,
    'selected_address_id' => $default_address_id,
    'user_id' => $user_id
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart & Checkout - E-commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #115E59;
            --text-on-primary: #ffffff;
        }
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 90;
        }
        .modal-content {
            z-index: 100;
            max-height: 90vh;
            overflow-y: auto;
        }
        /* Style the quantity input field */
        .qty-input {
            appearance: none;
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-gray-50">

    <?php include 'navbar.php'; ?>
    <div class="pt-28 lg:pt-32"></div>

    <div class="container mx-auto px-4 py-8 lg:py-12">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-8 text-center" data-aos="fade-down"><i class="fa-solid fa-basket-shopping text-[var(--primary-color)] mr-3"></i>Your Shopping Cart</h1>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md mb-6" data-aos="fade-down">
                <i class="fa-solid fa-circle-exclamation mr-3"></i><span><?= htmlspecialchars($error_message) ?></span>
            </div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md mb-6" data-aos="fade-down">
                <i class="fa-solid fa-check-circle mr-3"></i><span><?= htmlspecialchars($success_message) ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">

                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100" data-aos="fade-up">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center"><i class="fa-solid fa-boxes-stacked text-blue-500 mr-2"></i>Items in Cart</h2>

                    <?php if (empty($final_cart_items)): ?>
                        <div class="text-center py-10 text-gray-500">
                            <i class="fa-solid fa-shopping-bag fa-4x mb-4 text-gray-300"></i>
                            <p class="text-lg">Your cart is empty. <a href="products.php" class="text-[var(--primary-color)] hover:underline font-semibold">Start shopping now!</a></p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php
                            foreach ($final_cart_items as $item):
                            ?>
                            <div class="flex flex-col sm:flex-row items-center justify-between border-b pb-4 last:border-b-0 last:pb-0" data-aos="fade-up" data-aos-delay="100">

                                <div class="flex items-center w-full sm:w-auto flex-grow mb-4 sm:mb-0">
                                    <a href="product-details.php?id=<?= $item['product_id'] ?>" class="flex items-center">
                                        <img src="uploads/products/<?= htmlspecialchars($item['image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>" onerror="this.onerror=null;this.src='https://placehold.co/96x96/f3f4f6/374151?text=Product';" class="w-20 h-20 object-cover rounded-xl border mr-4 shadow-md hover:opacity-80 transition">
                                        <div class="flex-grow">
                                            <h3 class="text-lg font-semibold text-gray-800 hover:text-[var(--primary-color)] transition"><?= htmlspecialchars($item['name']) ?></h3>
                                            <p class="text-sm text-gray-500">Unit Price: <span class="font-medium text-gray-700">₹<?= number_format($item['price'], 2) ?></span></p>
                                        </div>
                                    </a>
                                </div>

                                <form method="POST" action="cart.php" class="flex items-center space-x-4 w-full sm:w-auto justify-end">
                                    <input type="hidden" name="cart_index" value="<?= $item['cart_index'] ?>">
                                    <input type="hidden" name="update_qty" value="1">

                                    <div class="flex items-center border rounded-xl overflow-hidden shadow-sm">
                                        <button type="button" onclick="changeQty(<?= $item['cart_index'] ?>, -1)" class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition"><i class="fa-solid fa-minus"></i></button>
                                        <input type="number" id="qty-<?= $item['cart_index'] ?>" name="qty" value="<?= $item['qty'] ?>" min="0" onchange="submitQtyForm(this.form)" class="qty-input w-12 text-center border-x py-2 text-gray-800 font-medium focus:ring-0 focus:outline-none">
                                        <button type="button" onclick="changeQty(<?= $item['cart_index'] ?>, 1)" class="px-3 py-2 text-gray-600 hover:bg-gray-100 transition"><i class="fa-solid fa-plus"></i></button>
                                    </div>

                                    <div class="font-bold text-gray-900 min-w-[100px] text-right">
                                        ₹<?= number_format($item['subtotal'], 2) ?>
                                    </div>

                                    <button type="button" onclick="confirmRemove(<?= $item['cart_index'] ?>, '<?= htmlspecialchars($item['name']) ?>')" class="text-red-500 hover:text-red-700 transition duration-300 transform hover:scale-110" title="Remove Item">
                                         <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-8">
                 <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 sticky top-4" data-aos="fade-left">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center"><i class="fa-solid fa-circle-check text-green-500 mr-2"></i>Order Summary & Checkout</h2>

                    <div class="flex justify-between items-center py-4 border-b border-gray-100">
                        <span class="text-lg text-gray-600 font-medium">Subtotal (<?= count($final_cart_items) ?> unique items)</span>
                        <span class="text-xl font-semibold text-gray-800">₹<?= number_format($cart_total, 2) ?></span>
                    </div>

                    <form method="POST" action="payment.php" id="checkout-form">
                        <input type="hidden" id="selected_address_input" name="selected_address" value="<?= $default_address_id ?>">

                        <div class="mt-4 mb-6 p-4 border rounded-xl bg-gray-50 flex flex-col items-start justify-between">
                            <div>
                                <p class="font-bold text-gray-800 flex items-center"><i class="fa-solid fa-location-dot text-red-500 mr-2"></i>Shipping To:</p>
                                <p id="current-address-display" class="text-gray-600 mt-1 ml-5 text-sm">
                                    <?php
                                        $current_addr = null;
                                        if (!empty($addresses) && $default_address_id > 0){
                                            $current_addr = array_filter($addresses, fn($a) => $a['id'] == $default_address_id);
                                            $current_addr = reset($current_addr);
                                        }
                                        if ($current_addr):
                                    ?>
                                        <?= htmlspecialchars($current_addr['address_line1']) ?>, <?= htmlspecialchars($current_addr['city']) ?> (<?= htmlspecialchars($current_addr['zip_code']) ?>)
                                    <?php else: ?>
                                        <span class="text-red-500 font-medium">No address saved. Please select or add one!</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <button type="button" onclick="openAddressModal()" class="w-full mt-3 md:mt-0 bg-[var(--primary-color)] text-[var(--text-on-primary)] text-sm font-semibold px-4 py-2 rounded-xl hover:brightness-110 transition duration-300 transform hover:scale-[1.01] shadow-md">
                                <i class="fa-solid fa-map-marked-alt mr-2"></i>Select/Manage Address
                            </button>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                             <p class="text-2xl font-extrabold text-gray-900 mb-4 flex justify-between items-center">
                                <span>TOTAL AMOUNT:</span>
                                <span>₹<?= number_format($cart_total, 2) ?></span>
                            </p>
                            <?php
                                $is_checkout_disabled = empty($final_cart_items) || empty($addresses);
                            ?>
                            <button type="submit" id="checkoutBtn" class="w-full bg-green-600 text-white hover:bg-green-700 font-bold py-3 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-lg shadow-green-600/30 <?= $is_checkout_disabled ? 'opacity-50 cursor-not-allowed' : '' ?>"
                            <?= $is_checkout_disabled ? 'disabled' : '' ?>>
                                <i class="fa-solid fa-wallet mr-3"></i>
                                Proceed to Payment (Razorpay)
                            </button>
                            <?php if ($is_checkout_disabled): ?>
                                <p class="text-sm text-red-500 mt-2 text-center font-medium">
                                    <?php if(empty($final_cart_items)) echo "Your cart is empty. "; ?>
                                    <?php if(empty($addresses)) echo "You must select or add a shipping address. "; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <div id="address-modal" class="hidden fixed inset-0 flex items-center justify-center p-4" aria-modal="true" role="dialog">
        <div class="modal-backdrop" onclick="closeAddressModal()"></div>
        <div class="modal-content bg-white w-full max-w-xl rounded-2xl shadow-3xl transform transition-all duration-300 ease-out p-6 sm:p-8 relative">

            <div class="flex justify-between items-center pb-4 border-b border-gray-100 mb-6">
                <h3 class="text-2xl font-extrabold text-gray-900 flex items-center"><i class="fa-solid fa-location-crosshairs text-purple-600 mr-3"></i>Select Shipping Address</h3>
                <button type="button" onclick="closeAddressModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fa-solid fa-times fa-lg"></i>
                </button>
            </div>

            <div class="space-y-4">
                <h4 class="text-xl font-bold text-gray-800 flex items-center"><i class="fa-solid fa-bookmark text-blue-500 mr-2"></i>Your Saved Addresses</h4>
                <div id="saved-addresses-container" class="space-y-3 max-h-72 overflow-y-auto pr-2">
                    <?php if (empty($addresses)): ?>
                        <div class="text-center py-5 text-gray-500 border border-dashed p-4 rounded-xl bg-gray-50">
                            <i class="fa-solid fa-house-chimney fa-2x mb-2 text-gray-300"></i>
                            <p class="text-sm">No saved addresses. Click "Add New Address" below to get started!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($addresses as $address): ?>
                            <label class="flex items-start p-3 border rounded-xl cursor-pointer hover:bg-gray-50 transition duration-300 shadow-sm address-radio-label" data-address-id="<?= $address['id'] ?>" data-address-line1="<?= htmlspecialchars($address['address_line1']) ?>" data-address-city="<?= htmlspecialchars($address['city']) ?>" data-address-zip="<?= htmlspecialchars($address['zip_code']) ?>">
                                <input type="radio" name="modal_selected_address" value="<?= $address['id'] ?>" class="text-[var(--primary-color)] h-5 w-5 focus:ring-[var(--primary-color)] mt-1" <?= $address['id'] == $default_address_id ? 'checked' : '' ?>>
                                <div class="ml-4 flex-grow">
                                    <p class="font-semibold text-gray-800 flex items-center">
                                        <i class="fa-solid fa-location-dot text-sm mr-2 text-[var(--primary-color)]"></i>
                                        <?= htmlspecialchars($address['address_line1']) ?>
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        <?= htmlspecialchars($address['city']) ?>, <?= htmlspecialchars($address['state']) ?> - <?= htmlspecialchars($address['zip_code']) ?>
                                    </p>
                                </div>
                                <?php if ($address['is_default']): ?>
                                    <span class="text-xs font-bold text-green-600 bg-green-100 px-3 py-1 rounded-full ml-auto whitespace-nowrap">DEFAULT</span>
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <hr class="my-4">
                
                <button type="button" onclick="openAddAddressPopup()" class="w-full mt-4 bg-orange-500 text-white hover:bg-orange-600 font-bold py-3 px-6 rounded-xl transition duration-300 shadow-md transform hover:scale-[1.005]">
                    <i class="fa-solid fa-plus-circle mr-3"></i> Add New Address
                </button>
                
                <button type="button" onclick="applySelectedAddress()" class="w-full mt-4 bg-purple-600 text-white hover:bg-purple-700 font-bold py-3 px-6 rounded-xl transition duration-300 shadow-md transform hover:scale-[1.005]">
                    <i class="fa-solid fa-hand-pointer mr-3"></i> Use Selected Address
                </button>
            </div>
        </div>
    </div>
    
    <div id="removeConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
        <div class="fixed inset-0 bg-gray-900/50"></div>
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-auto p-6 text-center z-10" data-aos="zoom-in">
            <i class="fa-solid fa-trash-can fa-3x text-red-500 mb-4 animate-shake"></i>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Confirm Removal</h3>
            <p id="remove-message" class="text-gray-600 mb-6">Are you sure you want to remove this item?</p>
            <div class="flex justify-center space-x-4">
                <button id="cancelRemoveBtn" class="bg-gray-300 text-gray-800 font-semibold py-2 px-6 rounded-lg hover:bg-gray-400 transition">Cancel</button>
                <button id="confirmRemoveBtn" class="bg-red-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-red-700 transition">Remove</button>
            </div>
        </div>
    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, easing: 'ease-in-out-quad' });

        // --- Cart Quantity Management Functions ---
        function submitQtyForm(form) {
            form.submit();
        }

        function changeQty(cartIndex, delta) {
            const input = document.getElementById(`qty-${cartIndex}`);
            let currentQty = parseInt(input.value);
            let newQty = currentQty + delta;

            if (newQty < 0) newQty = 0;

            input.value = newQty;

            setTimeout(() => {
                input.form.submit();
            }, 100);
        }

        // --- Remove Confirmation Modal Logic ---
        const removeConfirmModal = document.getElementById('removeConfirmModal');
        const removeMessage = document.getElementById('remove-message');
        const cancelRemoveBtn = document.getElementById('cancelRemoveBtn');
        const confirmRemoveBtn = document.getElementById('confirmRemoveBtn');
        let pendingRemoveIndex = null;

        function confirmRemove(cartIndex, productName) {
            pendingRemoveIndex = cartIndex;
            removeMessage.textContent = `Are you sure you want to remove "${productName}" from your cart?`;
            removeConfirmModal.classList.remove('hidden');
        }

        cancelRemoveBtn.addEventListener('click', () => {
            removeConfirmModal.classList.add('hidden');
            pendingRemoveIndex = null;
        });

        confirmRemoveBtn.addEventListener('click', () => {
            if (pendingRemoveIndex !== null) {
                const input = document.getElementById(`qty-${pendingRemoveIndex}`);
                if (input) {
                    input.value = 0;
                    input.form.submit();
                }
                removeConfirmModal.classList.add('hidden');
                pendingRemoveIndex = null;
            }
        });


        // --- Address Modal Functions ---
        const addressModal = document.getElementById('address-modal');
        const selectedAddressInput = document.getElementById('selected_address_input');
        const currentAddressDisplay = document.getElementById('current-address-display');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const defaultAddressId = <?= $default_address_id ?>;


        function openAddressModal() {
            addressModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeAddressModal() {
            addressModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        
        function openAddAddressPopup() {
             // Calculate center position
            const width = 600;
            const height = 700;
            const left = (screen.width / 2) - (width / 2);
            const top = (screen.height / 2) - (height / 2);

            const newWindow = window.open('add_address.php', 'AddAddressWindow', 
                `width=${width},height=${height},top=${top},left=${left},
                 toolbar=no,location=no,menubar=no,status=no,resizable=yes,scrollbars=yes`);
            
            if (newWindow) {
                newWindow.focus();
            }
        }
        
        window.refreshParent = function() {
            window.location.reload();
        }


        function applySelectedAddress() {
            const selectedRadio = document.querySelector('input[name="modal_selected_address"]:checked');

            if (selectedRadio) {
                const selectedId = selectedRadio.value;
                const displayElement = document.querySelector(`.address-radio-label[data-address-id="${selectedId}"]`);

                const line1 = displayElement.dataset.addressLine1;
                const city = displayElement.dataset.addressCity;
                const zip = displayElement.dataset.addressZip;
                const displayText = `${line1}, ${city} (${zip})`;

                // Update the hidden input in the main form (which goes to payment.php)
                selectedAddressInput.value = selectedId;

                // Update the display text
                currentAddressDisplay.innerHTML = displayText;
                currentAddressDisplay.classList.remove('text-red-500', 'font-medium');
                currentAddressDisplay.classList.add('text-gray-600');
                
                // Re-enable checkout button if cart is not empty and an address is selected (handled by PHP)
                if (<?= count($final_cart_items) > 0 ? 'true' : 'false' ?> && selectedId > 0) {
                     checkoutBtn.disabled = false;
                     checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }

                closeAddressModal();
            } else {
                 alert("Please select an address before closing or click 'Add New Address'.");
            }
        }

        // --- Client Cart Migration Script (Runs only if not yet migrated) ---
        document.addEventListener('DOMContentLoaded', () => {
            const clientCart = localStorage.getItem('cart');

            if (clientCart && clientCart !== '[]' && JSON.parse(clientCart).length > 0) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'cart.php';
                form.style.display = 'none';

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'client_cart';
                input.value = clientCart;

                form.appendChild(input);
                document.body.appendChild(form);

                localStorage.setItem('cart', '[]');
                if (window.updateCartCount) {
                    window.updateCartCount();
                }
                form.submit();
            }

            if (defaultAddressId > 0) {
                const defaultRadio = document.querySelector(`input[name="modal_selected_address"][value="${defaultAddressId}"]`);
                if (defaultRadio) {
                    defaultRadio.checked = true;
                }
            }
        });
    </script>
</body>
</html>