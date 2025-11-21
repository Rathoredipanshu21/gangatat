<?php
session_start();
require_once 'config/db.php';

// --- Autoload (Razorpay SDK + PHPMailer will be loaded where needed) ---
if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    // Try some common locations
    if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
        require_once __DIR__ . '/../vendor/autoload.php';
    } elseif (file_exists('/vendor/autoload.php')) {
        require_once '/vendor/autoload.php';
    } else {
        // If your vendor autoload is somewhere else, fix the path here.
        // We will still continue but Razorpay order creation will fail if SDK missing.
        // For best results ensure vendor/autoload.php is present.
        // require 'path/to/your/vendor/autoload.php';
    }
} else {
    require_once __DIR__ . '/vendor/autoload.php';
}

use Razorpay\Api\Api;

/**
 * Robust .env loader: tries getenv first; if empty, parse common .env file locations.
 */
function load_env_into_getenv() {
    $keys = ['RAZORPAY_KEY_ID','RAZORPAY_KEY_SECRET','MAIL_USERNAME','MAIL_PASSWORD','MAIL_HOST','MAIL_PORT','MAIL_FROM_NAME'];
    foreach ($keys as $k) {
        if (getenv($k) !== false && getenv($k) !== '') continue;
    }

    $possibleFiles = [
        __DIR__ . '/.env',
        dirname(__DIR__) . '/.env',
        '/var/www/.env',
        '/mnt/data/.env',
    ];

    foreach ($possibleFiles as $f) {
        if (file_exists($f) && is_readable($f)) {
            $lines = file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#') continue;
                if (strpos($line, '=') === false) continue;
                [$name, $value] = array_map('trim', explode('=', $line, 2));
                // Remove surrounding quotes if present
                $value = preg_replace('/^"(.*)"$/', '$1', $value);
                $value = preg_replace("/^'(.*)'$/", '$1', $value);
                // set both $_ENV and putenv so getenv can fetch it
                $_ENV[$name] = $value;
                putenv("$name=$value");
            }
            break;
        }
    }
}

load_env_into_getenv();

// Use getenv() with sensible fallbacks
define('RAZORPAY_KEY_ID', getenv('RAZORPAY_KEY_ID') ?: 'rzp_test_Rffv3caR5HuKXx');
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: 'xB35oUWsVF4bE98RS9xEqtaK');

// Check if cart data is available
if (empty($_SESSION['checkout_data']['cart_items']) || empty($_SESSION['checkout_data']['cart_total'])) {
    $_SESSION['error_message'] = "Cart data not found. Please review your cart.";
    header("Location: cart.php");
    exit();
}

$checkout_data = $_SESSION['checkout_data'];
$user_id = $checkout_data['user_id'];
$cart_total = $checkout_data['cart_total'];
$selected_address_id = (int)($_POST['selected_address'] ?? $checkout_data['selected_address_id'] ?? 0);

// Ensure total is positive and numeric
if (!is_numeric($cart_total) || $cart_total <= 0) {
    $_SESSION['error_message'] = "Cannot process payment: Invalid or zero order total. Please re-add items to your cart.";
    header("Location: cart.php");
    exit();
}

if ($selected_address_id <= 0) {
    $_SESSION['error_message'] = "Please select a valid shipping address.";
    header("Location: cart.php");
    exit();
}

// Fetch selected address details for display and Razorpay prefill
$address_details = null;
$stmt_addr = $conn->prepare("SELECT address_line1, city, zip_code FROM shipping_addresses WHERE id = ? AND user_id = ?");

if ($stmt_addr === false) {
    error_log("SQL Error (Address Fetch): " . $conn->error);
    $_SESSION['error_message'] = "A critical database error occurred while fetching address details. Please contact support.";
    header("Location: cart.php");
    exit();
}

$stmt_addr->bind_param("ii", $selected_address_id, $user_id);
$stmt_addr->execute();
$result = $stmt_addr->get_result();
$address_details = $result->fetch_assoc();
$stmt_addr->close();

// Fetch user details for Razorpay prefill
$user_details = null;
$stmt_user = $conn->prepare("SELECT email, name, contact AS phone FROM users WHERE id = ?");

if ($stmt_user === false) {
    error_log("SQL Error (User Fetch): " . $conn->error);
    $_SESSION['error_message'] = "A critical database error occurred while fetching user details.";
    header("Location: cart.php");
    exit();
}

$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result = $stmt_user->get_result();
$user_details = $result->fetch_assoc();
$stmt_user->close();

if (!$address_details || !$user_details) {
    $_SESSION['error_message'] = "Error fetching user or address details. Please check your address book.";
    header("Location: cart.php");
    exit();
}

// Prepare Prefill Data (Ensure no empty fields)
$prefill_name = !empty($user_details['name']) ? $user_details['name'] : 'Customer ' . $user_id;
$prefill_email = !empty($user_details['email']) ? $user_details['email'] : 'default_' . $user_id . '@example.com';
$prefill_contact = !empty($user_details['phone']) ? $user_details['phone'] : '9999999999';

// Amount must be in the smallest currency unit (paise)
$amount_in_paise = round($cart_total * 100);

// --- Razorpay Server-Side Order Creation ---
$razorpay_order_id = null;

try {
    $api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
    $razorpay_order = $api->order->create([
        'receipt' => 'rcpt_' . time(),
        'amount' => $amount_in_paise,
        'currency' => 'INR',
        'payment_capture' => 1
    ]);
    $razorpay_order_id = $razorpay_order['id'];
} catch (Exception $e) {
    error_log("Razorpay Order Creation Error: " . $e->getMessage());
    $_SESSION['error_message'] = "Payment initialization failed. Razorpay API Error: " . $e->getMessage();
    header("Location: cart.php");
    exit();
}

// Store required details for order.php callback
$_SESSION['razorpay_order_details'] = [
    'order_id' => $razorpay_order_id,
    'amount' => $amount_in_paise,
    'user_id' => $user_id,
    'address_id' => $selected_address_id,
    'cart_items' => $checkout_data['cart_items'], // include items to save later
];

// PHP to JSON for JavaScript
$js_options = [
    'key' => RAZORPAY_KEY_ID,
    'amount' => $amount_in_paise,
    'currency' => 'INR',
    'name' => 'Gangatat E-commerce',
    'description' => 'Online Order Payment',
    'image' => 'path/to/your/logo.png',
    'order_id' => $razorpay_order_id,
    'callback_url' => 'order.php',
    'prefill' => [
        'name' => $prefill_name,
        'email' => $prefill_email,
        'contact' => $prefill_contact,
    ],
    'theme' => [
        'color' => '#115E59'
    ]
];
$js_options_json = json_encode($js_options);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Gateway - Razorpay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        :root { --primary-color: #115E59; }
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="bg-gray-50">

    <?php if (file_exists('navbar.php')) include 'navbar.php'; ?>
    <div class="pt-28 lg:pt-32"></div>

    <div class="container mx-auto px-4 py-8 lg:py-12">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-8 text-center"><i class="fa-solid fa-credit-card text-blue-500 mr-3"></i>Confirm & Pay</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center"><i class="fa-solid fa-shield-halved text-green-600 mr-2"></i>Secure Payment</h2>

                    <p class="text-lg text-gray-700 mb-4">You are about to pay <strong>₹<?= number_format($cart_total, 2) ?></strong> for your order.</p>
                    <p class="text-sm text-gray-500 mb-8">Click the button below to open the <strong>Razorpay</strong> payment gateway in a secure pop-up window.</p>

                    <button id="rzp-button" class="w-full bg-indigo-600 text-white hover:bg-indigo-700 font-bold py-3 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-lg shadow-indigo-600/30">
                        <i class="fa-solid fa-money-bill-wave mr-3"></i>
                        Pay Now with Razorpay
                    </button>
                    <p class="text-xs text-gray-400 mt-3 text-center">Order ID: <?= htmlspecialchars($razorpay_order_id) ?></p>

                </div>
            </div>

            <div class="lg:col-span-1 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 sticky top-4">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center"><i class="fa-solid fa-receipt text-orange-500 mr-2"></i>Order Summary</h2>

                    <div class="space-y-3 pb-4 border-b">
                        <?php foreach($checkout_data['cart_items'] as $item): ?>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span class="truncate"><?= htmlspecialchars($item['name']) ?> (x<?= $item['qty'] ?>)</span>
                                <span>₹<?= number_format($item['subtotal'], 2) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex justify-between items-center py-4 border-b border-gray-100">
                        <span class="text-lg text-gray-600 font-medium">Subtotal</span>
                        <span class="text-xl font-semibold text-gray-800">₹<?= number_format($cart_total, 2) ?></span>
                    </div>

                    <div class="pt-4">
                        <p class="text-2xl font-extrabold text-gray-900 mb-4 flex justify-between items-center">
                            <span>TOTAL PAID:</span>
                            <span>₹<?= number_format($cart_total, 2) ?></span>
                        </p>
                        <div class="p-3 border rounded-xl bg-gray-50 text-sm">
                            <p class="font-bold text-gray-800 flex items-center mb-1"><i class="fa-solid fa-truck-fast text-red-500 mr-2"></i>Shipping To:</p>
                            <p class="text-gray-600 ml-5">
                                <?= htmlspecialchars($address_details['address_line1']) ?>, <?= htmlspecialchars($address_details['city']) ?> (<?= htmlspecialchars($address_details['zip_code']) ?>)
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<script>
    // --- Razorpay Payment Initiation ---
    const options = <?= $js_options_json ?>;

    options.handler = function (response){
        // Success response from Razorpay, redirect to order.php with payment details
        window.location.href = 'order.php?payment_id=' + encodeURIComponent(response.razorpay_payment_id) +
                                '&order_id=' + encodeURIComponent(response.razorpay_order_id) +
                                '&signature=' + encodeURIComponent(response.razorpay_signature);
    };

    options.modal = {
        ondismiss: function(){
            console.log('Payment window closed without completing payment.');
        }
    };

    const rzp = new Razorpay(options);

    document.getElementById('rzp-button').onclick = function(e){
        rzp.open();
        e.preventDefault();
    }
</script>
</body>
</html>
