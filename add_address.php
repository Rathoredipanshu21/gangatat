<?php
session_start();
require_once 'config/db.php'; // Include the database configuration

// --- 1. MANDATORY AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login, but since this is a pop-up, we just show a message.
    die("<div style='padding: 20px; text-align: center;'>Please log in to add an address.</div>");
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Helper to sanitize and validate input
function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

// --- 2. Handle New Address Submission ---
if (isset($_POST['add_address'])) {
    $address_line1 = sanitize($conn, $_POST['address_line1'] ?? '');
    $address_line2 = sanitize($conn, $_POST['address_line2'] ?? '');
    $city = sanitize($conn, $_POST['city'] ?? '');
    $state = sanitize($conn, $_POST['state'] ?? '');
    $zip_code = sanitize($conn, $_POST['zip_code'] ?? '');
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    
    // Validate required fields
    if (empty($address_line1) || empty($city) || empty($state) || empty($zip_code)) {
        $error_message = "All required fields (Line 1, City, State, Zip) must be filled.";
    } else {
        try {
            // Check if this is the first address for the user. If so, make it the default.
            $check_stmt = $conn->prepare("SELECT COUNT(id) AS address_count FROM shipping_addresses WHERE user_id = ?");
            $check_stmt->bind_param("i", $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result()->fetch_assoc();
            $address_count = $check_result['address_count'];
            $check_stmt->close();

            if ($address_count == 0) {
                $is_default = 1; // Force the first address to be default
            }

            // If the new address is set as default, unset the existing default
            if ($is_default) {
                $update_stmt = $conn->prepare("UPDATE shipping_addresses SET is_default = 0 WHERE user_id = ?");
                $update_stmt->bind_param("i", $user_id);
                $update_stmt->execute();
                $update_stmt->close();
            }

            // Insert the new address
            $stmt = $conn->prepare("INSERT INTO shipping_addresses (user_id, address_line1, address_line2, city, state, zip_code, is_default) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssssi", $user_id, $address_line1, $address_line2, $city, $state, $zip_code, $is_default);
            
            if ($stmt->execute()) {
                $success_message = "Address saved successfully! Closing in 3 seconds...";
                
                // Use JavaScript to close the pop-up and refresh the parent window
                echo "<script>
                        if (window.opener && !window.opener.closed && typeof window.opener.refreshParent === 'function') {
                            window.opener.refreshParent();
                        }
                        setTimeout(() => {
                            window.close();
                        }, 3000);
                      </script>";
                
            } else {
                $error_message = "Database Error: Could not save address.";
            }
            $stmt->close();

        } catch (Exception $e) {
            $error_message = "An unexpected error occurred: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Address</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #115E59;
        }
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #e2e8f0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .stylish-modal {
            background-color: #ffffff;
            border-radius: 1.5rem; /* 24px */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4), /* Default shadow */
                        0 8px 10px -6px rgba(0, 0, 0, 0.4),  /* Default shadow */
                        0 0 0 10px rgba(17, 94, 89, 0.1); /* Custom deep shadow */
            padding: 3rem; /* 48px */
            max-width: 550px;
            width: 100%;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        input[type="text"]:focus, input[type="checkbox"]:focus {
            --tw-ring-color: var(--primary-color) !important;
        }
    </style>
</head>
<body>

    <div class="stylish-modal">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-6 text-center flex items-center justify-center">
            <i class="fa-solid fa-plus-circle text-orange-500 mr-3"></i> Add New Shipping Address
        </h1>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md mb-6">
                <i class="fa-solid fa-circle-exclamation mr-3"></i><span><?= htmlspecialchars($error_message) ?></span>
            </div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md mb-6">
                <i class="fa-solid fa-check-circle mr-3"></i><span><?= htmlspecialchars($success_message) ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (!$success_message): // Hide form after successful submission ?>
            <form method="POST" action="add_address.php" class="space-y-4">
                <input type="hidden" name="add_address" value="1">
                
                <div class="relative">
                    <i class="fa-solid fa-road absolute left-4 top-3.5 text-gray-400"></i>
                    <input type="text" name="address_line1" placeholder="Address Line 1 (Street/Building) *" required class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                </div>
                <div class="relative">
                    <i class="fa-solid fa-building-columns absolute left-4 top-3.5 text-gray-400"></i>
                    <input type="text" name="address_line2" placeholder="Address Line 2 (Optional: Landmark)" class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="relative">
                        <i class="fa-solid fa-city absolute left-4 top-3.5 text-gray-400"></i>
                        <input type="text" name="city" placeholder="City *" required class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>
                    <div class="relative">
                        <i class="fa-solid fa-map-pin absolute left-4 top-3.5 text-gray-400"></i>
                        <input type="text" name="state" placeholder="State *" required class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>
                </div>

                <div class="relative">
                    <i class="fa-solid fa-hashtag absolute left-4 top-3.5 text-gray-400"></i>
                    <input type="text" name="zip_code" placeholder="Zip Code *" required maxlength="10" class="w-full pl-12 pr-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                </div>
                
                <div class="flex items-center pt-2">
                    <input type="checkbox" id="is_default" name="is_default" class="h-5 w-5 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <label for="is_default" class="ml-3 text-sm font-medium text-gray-700">Set as Default Shipping Address</label>
                </div>

                <button type="submit" class="w-full bg-[var(--primary-color)] text-white hover:brightness-110 font-bold py-3.5 px-6 rounded-xl transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-lg shadow-[var(--primary-color)]/30">
                    <i class="fa-solid fa-floppy-disk mr-3"></i>
                    Save New Address
                </button>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>