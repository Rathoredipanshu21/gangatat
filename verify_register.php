<?php
session_start();
require_once 'config/db.php'; // Include the database configuration

$error_message = '';
$success_message = '';

// Check if registration data is available in session
if (!isset($_SESSION['reg_data']) || !isset($_SESSION['reg_data']['email'])) {
    // If not, redirect back to registration page
    $_SESSION['error_message'] = "Please complete the registration form first.";
    header("Location: register.php");
    exit();
}

$email_to_verify = htmlspecialchars($_SESSION['reg_data']['email']);

// --- Handle OTP Verification Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    $user_otp = trim($_POST['otp']);
    $stored_otp = $_SESSION['reg_data']['otp'] ?? null;
    $data = $_SESSION['reg_data'] ?? null;

    if ($user_otp === $stored_otp && $data) {
        // OTP is correct - Finalize registration
        
        // Insert user into database
        // NOTE: The password_hash column must be large enough (e.g., VARCHAR(255))
        $stmt = $conn->prepare("INSERT INTO users (name, contact, email, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $data['name'], $data['contact'], $data['email'], $data['password_hash']);
        
        if ($stmt->execute()) {
            // Get the newly created user ID
            $new_user_id = $conn->insert_id;
            $stmt->close();
            
            // --- CRITICAL: Automatically log in the user as requested ---
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['user_name'] = $data['name'];

            // Clear session registration data
            unset($_SESSION['reg_data']);
            
            $_SESSION['success_message'] = "Registration successful! Welcome to GANGA TAT. You are now logged in.";
            
            // Redirect to cart.php as requested
            header("Location: cart.php");
            exit();
        } else {
            $error_message = "Database error: Registration failed. " . $conn->error;
        }
        $stmt->close();

    } else {
        $error_message = "Invalid OTP. Please check your email and try again.";
    }
}

// Handle request to resend OTP (simple redirect back to register.php to regenerate/resend)
if (isset($_GET['resend'])) {
    // We clear the current session data so register.php generates a new OTP
    unset($_SESSION['reg_data']); 
    header("Location: register.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Verify OTP</title>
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
        /* Hide spin buttons on number input */
        input[type=text]::-webkit-inner-spin-button, 
        input[type=text]::-webkit-outer-spin-button { 
          -webkit-appearance: none; 
          margin: 0; 
        }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen pt-20 pb-10">

    <div class="w-full max-w-md mx-4">
        <div class="bg-white p-6 sm:p-8 md:p-10 rounded-2xl shadow-2xl border border-gray-100" data-aos="zoom-in" data-aos-duration="700">
            
            <div class="text-center mb-8">
                <i class="fa-solid fa-shield-halved fa-3x text-yellow-500 mb-3 animate-bounce"></i>
                <h1 class="text-3xl font-bold text-gray-800">Verify Your Email</h1>
                <p class="text-gray-500 mt-1 text-sm">
                    Enter the 6-digit code sent to <span class="font-semibold text-[var(--primary-color)] break-all"><?= $email_to_verify ?></span>.
                </p>
            </div>

            <?php if ($error_message): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex justify-between items-start" data-aos="fade-down">
                    <div><i class="fa-solid fa-circle-exclamation mr-3 mt-1"></i><span><?= htmlspecialchars($error_message) ?></span></div>
                </div>
            <?php endif; ?>
            <?php if ($success_message): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex justify-between items-start" data-aos="fade-down">
                    <div><i class="fa-solid fa-check-circle mr-3 mt-1"></i><span><?= htmlspecialchars($success_message) ?></span></div>
                </div>
            <?php endif; ?>

            <!-- OTP Verification Form -->
            <form method="POST" action="verify_register.php">
                <input type="hidden" name="verify_otp" value="1">
                <div class="space-y-6">
                    <div class="relative" data-aos="fade-up" data-aos-delay="100">
                        <i class="fa-solid fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="otp" placeholder="6-Digit OTP" required maxlength="6" pattern="[0-9]{6}" class="w-full pl-12 pr-4 py-4 text-center text-2xl font-mono border-4 border-gray-300 rounded-xl focus:ring-4 focus:ring-yellow-500 focus:border-transparent transition tracking-widest" data-aos="flip-up" data-aos-delay="200">
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white hover:bg-green-700 font-bold py-3 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-lg shadow-green-600/30" data-aos="fade-up" data-aos-delay="300">
                        <i class="fa-solid fa-check-circle mr-3"></i>
                        Verify & Complete Registration
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center text-sm space-y-2">
                <a href="verify_register.php?resend=1" class="text-blue-500 hover:text-blue-700 font-medium transition duration-300 block" data-aos="fade-up" data-aos-delay="400">
                    <i class="fa-solid fa-redo mr-1"></i> Resend OTP (This will clear data and re-send the email)
                </a>
                <a href="register.php" class="text-gray-500 hover:text-red-500 transition duration-300 block" data-aos="fade-up" data-aos-delay="500">
                    <i class="fa-solid fa-arrow-left-long mr-1"></i> Change Email / Go Back
                </a>
            </div>
            
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, easing: 'ease-in-out-quad' });

        // Input validation for OTP (only allow digits)
        const otpInput = document.querySelector('input[name="otp"]');
        if(otpInput) {
            otpInput.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    </script>
</body>
</html>