<?php
session_start();
// Include the database configuration (assumed to be in config/db.php)
require_once 'config/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
// NOTE: This requires you to run 'composer require phpmailer/phpmailer'
require 'vendor/autoload.php'; 

$error_message = '';
$success_message = '';

// --- Load .env credentials (Essential for PHPMailer) ---
// NOTE: Ensure you have a .env file configured.
if (!file_exists('.env')) {
    $error_message = "FATAL: .env file not found. Cannot send email.";
} else {
    $env = parse_ini_file('.env');
    $mail_username = $env['MAIL_USERNAME'] ?? '';
    $mail_password = $env['MAIL_PASSWORD'] ?? '';
    $mail_host = $env['MAIL_HOST'] ?? 'smtp.example.com';
    $mail_port = $env['MAIL_PORT'] ?? 587;
    $mail_from_name = $env['MAIL_FROM_NAME'] ?? 'Support Team';
}

// --- Function to send OTP Email ---
function send_otp_email($recipient_email, $recipient_name, $otp_code, $mail_config) {
    if (empty($mail_config['username']) || empty($mail_config['password'])) {
        error_log("Mail credentials missing. Cannot send OTP email.");
        return false;
    }
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $mail_config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $mail_config['username'];
        $mail->Password = $mail_config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $mail_config['port'];
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($mail_config['username'], $mail_config['from_name']);
        $mail->addAddress($recipient_email, $recipient_name);
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Account - Your OTP Code';
        
        $email_body = "
            <div style='font-family: Poppins, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 20px auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
                <div style='background-color: #115E59; color: white; padding: 25px; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;'>
                    <h2 style='margin: 0; font-size: 24px;'>OTP Verification</h2>
                </div>
                <div style='padding: 30px; text-align: center;'>
                    <p style='font-size: 16px;'>Hello <strong>" . htmlspecialchars($recipient_name) . "</strong>,</p>
                    <p style='font-size: 16px;'>Use the verification code below to complete your registration:</p>
                    <div style='background-color: #f4f4f4; border: 2px solid #ddd; padding: 15px; margin: 25px 0; border-radius: 8px;'>
                        <p style='margin: 0; font-size: 32px; font-weight: bold; color: #115E59; letter-spacing: 3px;'>$otp_code</p>
                    </div>
                    <p style='font-size: 14px; color: #777;'>This code will expire shortly. Please do not share it with anyone.</p>
                </div>
                <div style='background-color: #f9f9f9; padding: 15px; text-align: center; color: #888; font-size: 12px; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;'>
                    <p style='margin: 0;'>Thank you for registering.</p>
                </div>
            </div>
        ";

        $mail->Body = $email_body;
        return $mail->send();

    } catch (Exception $e) {
        // Log the error for debugging
        error_log("OTP Email failed to send to $recipient_email. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

$mail_config = [
    'username' => $mail_username,
    'password' => $mail_password,
    'host' => $mail_host,
    'port' => $mail_port,
    'from_name' => $mail_from_name
];


// --- Handle Registration Data Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($name) || empty($contact) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10}$/', $contact)) {
        $error_message = "Please enter a valid 10-digit contact number.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if email or contact already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR contact = ? LIMIT 1");
        $stmt->bind_param("ss", $email, $contact);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error_message = "User with this email or contact already exists. Please login.";
        } else {
            // Generate OTP (6 digits)
            $otp = mt_rand(100000, 999999);
            
            // Save data to session for the verification step
            $_SESSION['reg_data'] = [
                'name' => $name,
                'contact' => $contact,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'otp' => (string)$otp
            ];

            // Send OTP email
            if (send_otp_email($email, $name, $otp, $mail_config)) {
                // Redirect to the verification page
                header("Location: verify_register.php");
                exit();
            } else {
                $error_message = "Failed to send OTP email. Check logs and .env file.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Create Account</title>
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
        input[type=tel]::-webkit-inner-spin-button, 
        input[type=tel]::-webkit-outer-spin-button { 
          -webkit-appearance: none; 
          margin: 0; 
        }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen pt-20 pb-10">

    <div class="w-full max-w-lg mx-4">
        <div class="bg-white p-6 sm:p-8 md:p-10 rounded-2xl shadow-2xl border border-gray-100" data-aos="zoom-in" data-aos-duration="700">
            
            <div class="text-center mb-8">
                <i class="fa-solid fa-user-plus fa-3x text-[var(--primary-color)] mb-3 animate-bounce"></i>
                <h1 class="text-3xl font-bold text-gray-800">Create Your Account</h1>
                <p class="text-gray-500 mt-1 text-sm">Fill in your details to begin the two-step verification process.</p>
            </div>

            <?php if ($error_message): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex justify-between items-start" data-aos="fade-down">
                    <div><i class="fa-solid fa-circle-exclamation mr-3 mt-1"></i><span><?= htmlspecialchars($error_message) ?></span></div>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" action="register.php">
                <input type="hidden" name="register" value="1">
                <div class="space-y-5">
                    
                    <div class="relative" data-aos="fade-up" data-aos-delay="100">
                        <i class="fa-solid fa-user-circle absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="name" placeholder="Full Name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>

                    <div class="relative" data-aos="fade-up" data-aos-delay="200">
                        <i class="fa-solid fa-phone-volume absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="tel" name="contact" placeholder="Contact Number (10 digits)" required value="<?= htmlspecialchars($_POST['contact'] ?? '') ?>" maxlength="10" pattern="[0-9]{10}" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>

                    <div class="relative" data-aos="fade-up" data-aos-delay="300">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" placeholder="Email Address" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>

                    <div class="relative" data-aos="fade-up" data-aos-delay="400">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" placeholder="Password (min 6 chars)" required class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>

                    <div class="relative" data-aos="fade-up" data-aos-delay="500">
                        <i class="fa-solid fa-lock-open absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="confirm_password" placeholder="Confirm Password" required class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                    </div>

                    <button type="submit" class="w-full bg-[var(--primary-color)] text-[var(--text-on-primary)] hover:brightness-110 font-bold py-3 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-lg shadow-[var(--primary-color)]/30" data-aos="fade-up" data-aos-delay="600">
                        <i class="fa-solid fa-paper-plane-top mr-3"></i>
                        Register & Send OTP
                    </button>
                </div>
            </form>
            
            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-600">Already have an account? 
                    <a href="login.php" class="text-[var(--primary-color)] font-semibold hover:underline transition duration-300">Login here</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, easing: 'ease-in-out-quad' });

        // Input validation for contact number (only allow digits)
        const contactInput = document.querySelector('input[name="contact"]');
        if(contactInput) {
            contactInput.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    </script>
</body>
</html>