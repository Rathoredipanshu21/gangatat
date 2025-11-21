<?php
session_start();
require_once 'config/db.php';
require 'vendor/autoload.php';

use Razorpay\Api\Api;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/*
------------------------------------------------------------
 LOAD ENV SETTINGS
------------------------------------------------------------
*/
function load_env() {
    $path = __DIR__ . '/.env';
    if (!file_exists($path)) return;

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $value = trim($value, "\"'");
            putenv("$name=$value");
        }
    }
}
load_env();

$MAIL_USERNAME   = getenv("MAIL_USERNAME");
$MAIL_PASSWORD   = getenv("MAIL_PASSWORD");
$MAIL_HOST       = getenv("MAIL_HOST");
$MAIL_PORT       = getenv("MAIL_PORT");
$MAIL_FROM_NAME  = getenv("MAIL_FROM_NAME");

$RAZORPAY_KEY_ID     = getenv("RAZORPAY_KEY_ID");
$RAZORPAY_KEY_SECRET = getenv("RAZORPAY_KEY_SECRET");


/*
------------------------------------------------------------
 VALIDATE PAYMENT URL PARAMS
------------------------------------------------------------
*/
if (
    empty($_GET['payment_id']) ||
    empty($_GET['order_id']) ||
    empty($_GET['signature']) ||
    empty($_SESSION['checkout_data'])
) {
    $_SESSION['error_message'] = "Missing payment data.";
    header("Location: cart.php");
    exit();
}

$payment_id       = $_GET['payment_id'];
$razorpay_order_id = $_GET['order_id'];
$signature         = $_GET['signature'];

// Checkout data
$checkout = $_SESSION['checkout_data'];
$user_id  = $checkout['user_id'];
$address_id = $checkout['selected_address_id'];
$total_amount = $checkout['cart_total'];
$cart_items   = $checkout['cart_items'];


/*
------------------------------------------------------------
 VERIFY RAZORPAY SIGNATURE
------------------------------------------------------------
*/
try {
    $api = new Api($RAZORPAY_KEY_ID, $RAZORPAY_KEY_SECRET);

    $api->utility->verifyPaymentSignature([
        'razorpay_order_id'   => $razorpay_order_id,
        'razorpay_payment_id' => $payment_id,
        'razorpay_signature'  => $signature
    ]);

} catch (Exception $e) {
    $_SESSION['error_message'] = "Payment verification failed.";
    header("Location: cart.php");
    exit();
}


/*
------------------------------------------------------------
 FETCH USER & ADDRESS DETAILS
------------------------------------------------------------
*/
$user_stmt = $conn->prepare("SELECT name, email, contact FROM users WHERE id=?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

$addr_stmt = $conn->prepare("SELECT address_line1, city, zip_code FROM shipping_addresses WHERE id=?");
$addr_stmt->bind_param("i", $address_id);
$addr_stmt->execute();
$address = $addr_stmt->get_result()->fetch_assoc();
$addr_stmt->close();


/*
------------------------------------------------------------
 INSERT ORDER INTO `orders`
------------------------------------------------------------
*/
try {
    $conn->begin_transaction();

    $order_query = $conn->prepare("
        INSERT INTO orders (user_id, address_id, total_amount, payment_id, status, created_at)
        VALUES (?, ?, ?, ?, 'Completed', NOW())
    ");

    $order_query->bind_param("iids", $user_id, $address_id, $total_amount, $payment_id);
    $order_query->execute();

    $order_id = $conn->insert_id;
    $order_query->close();


    /*
    ------------------------------------------------------------
     INSERT ORDER ITEMS INTO `order_items`
    ------------------------------------------------------------
    */
    $item_stmt = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($cart_items as $item) {
        $pid  = $item['product_id'];
        $qty  = $item['qty'];
        $price = $item['price'];

        $item_stmt->bind_param("iiid", $order_id, $pid, $qty, $price);
        $item_stmt->execute();
    }

    $item_stmt->close();


    /*
    ------------------------------------------------------------
     COMMIT ORDER
    ------------------------------------------------------------
    */
    $conn->commit();

} catch (Exception $e) {

    $conn->rollback();
    error_log("ORDER INSERT ERROR: " . $e->getMessage());

    $_SESSION['error_message'] = "Order could not be finalized. (Ref: $payment_id)";
    header("Location: cart.php");
    exit();
}


/*
------------------------------------------------------------
 SEND EMAILS (ADMIN + USER)
------------------------------------------------------------
*/

# Fetch admin emails
$admin_emails = [];
$res = $conn->query("SELECT email FROM admin WHERE email IS NOT NULL AND email!=''");
while ($row = $res->fetch_assoc()) {
    $admin_emails[] = $row['email'];
}

if (empty($admin_emails)) {
    $admin_emails[] = $MAIL_USERNAME;
}


# Build HTML email
$email_body = "
<h2>New Order Received (#$order_id)</h2>
<p><strong>Payment ID:</strong> $payment_id</p>
<p><strong>Total Amount:</strong> ₹$total_amount</p>
<p><strong>Name:</strong> {$user['name']}</p>
<p><strong>Email:</strong> {$user['email']}</p>
<p><strong>Contact:</strong> {$user['contact']}</p>
<p><strong>Address:</strong> {$address['address_line1']}, {$address['city']} ({$address['zip_code']})</p>
<hr>
<h3>Items:</h3>";

foreach ($cart_items as $it) {
    $email_body .= $it['name'] . " (Qty: " . $it['qty'] . ") - ₹" . $it['subtotal'] . "<br>";
}


# Email sender function
function sendMailNow($to, $subject, $body, $MAIL_USERNAME, $MAIL_PASSWORD, $MAIL_HOST, $MAIL_PORT, $MAIL_FROM_NAME) {
    $m = new PHPMailer(true);

    try {
        $m->isSMTP();
        $m->Host = $MAIL_HOST;
        $m->SMTPAuth = true;
        $m->Username = $MAIL_USERNAME;
        $m->Password = $MAIL_PASSWORD;
        $m->SMTPSecure = 'tls';
        $m->Port = $MAIL_PORT;

        $m->setFrom($MAIL_USERNAME, $MAIL_FROM_NAME);
        $m->addAddress($to);

        $m->isHTML(true);
        $m->Subject = $subject;
        $m->Body = $body;

        $m->send();

    } catch (Exception $e) {
        error_log("Email Error: " . $e->getMessage());
    }
}


# Send to admins
foreach ($admin_emails as $admin) {
    sendMailNow($admin, "New Order Received #$order_id", $email_body, $MAIL_USERNAME, $MAIL_PASSWORD, $MAIL_HOST, $MAIL_PORT, $MAIL_FROM_NAME);
}

# Send to customer
sendMailNow($user['email'], "Your Order is Confirmed #$order_id", $email_body, $MAIL_USERNAME, $MAIL_PASSWORD, $MAIL_HOST, $MAIL_PORT, $MAIL_FROM_NAME);


# Clear session
unset($_SESSION['cart']);
unset($_SESSION['checkout_data']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(76, 175, 80, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(76, 175, 80, 0); }
        }
        @keyframes checkmark {
            0% { stroke-dashoffset: 200; }
            100% { stroke-dashoffset: 0; }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            color: #333;
        }
        .success-container {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 90%;
            animation: fadeIn 0.8s ease-out;
        }
        .icon-circle {
            width: 100px;
            height: 100px;
            background-color: #4CAF50; /* Green */
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 30px;
            animation: pulse 2s infinite;
        }
        .icon-circle svg {
            width: 60px;
            height: 60px;
            stroke: #fff;
            stroke-width: 4;
            stroke-linecap: round;
            stroke-linejoin: round;
            fill: none;
            display: block;
        }
        .checkmark {
            stroke-dasharray: 200;
            stroke-dashoffset: 200;
            animation: checkmark 0.75s ease-out 0.5s forwards;
        }
        h1 {
            color: #1a1a1a;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 700;
        }
        p {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 20px;
        }
        .details-box {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: left;
            border-left: 5px solid #007bff;
        }
        .details-box p {
            margin: 5px 0;
            font-size: 0.95em;
            color: #444;
        }
        .details-box strong {
            color: #1a1a1a;
        }
        .button {
            display: inline-block;
            background-color: #007bff; /* Blue */
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.2s;
        }
        .button:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        .footer-note {
            margin-top: 20px;
            font-size: 0.85em;
            color: #999;
        }
        .footer-note span {
            margin-right: 5px;
        }
    </style>
</head>
<body>

<div class="success-container">
    <div class="icon-circle">
        <svg viewBox="0 0 130 130" xmlns="http://www.w3.org/2000/svg">
            <polyline class="checkmark" points="30,65 55,90 100,45" />
        </svg>
    </div>

    <h1>🎉 Order Confirmed!</h1>
    <p>Your payment was successful and your order has been placed.</p>

    <div class="details-box">
        <p><strong>Order ID:</strong> #<?php echo htmlspecialchars($order_id); ?></p>
        <p><strong>Total Paid:</strong> ₹<?php echo htmlspecialchars($total_amount); ?></p>
    </div>

    <p>
        <span class="footer-note">📧</span> A detailed confirmation has been sent to **<?php echo htmlspecialchars($user['email']); ?>**. Please check your inbox.
    </p>

    <a href="index.php" class="button">
        🏠 Continue Shopping
    </a>
    
    <div class="footer-note">
        Redirecting to home page in 3 seconds...
    </div>
</div>

<script>
setTimeout(() => {
    window.location.href = "index.php";
}, 3000);
</script>

</body>
</html>