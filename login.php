<?php
session_start();
require_once 'config/db.php'; // Include the database configuration

$error_message = '';

// Handle redirect from successful registration/auto-login
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
} else {
    $success_message = '';
}

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: cart.php"); // Redirect logged-in users to cart
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error_message = "Email and Password are required.";
    } else {
        // Fetch user by email
        $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            // Check if there was a cart stored before login attempt
            if (isset($_SESSION['pre_login_cart'])) {
                // If yes, redirect to cart.php, which will handle the migration.
                header("Location: cart.php");
            } else {
                // If no pre-login cart, redirect to cart.php as requested.
                header("Location: cart.php");
            }
            exit();
        } else {
            $error_message = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - E-commerce Store</title>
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
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen pt-20 pb-10">

    <div class="w-full max-w-md mx-4">
        <div class="bg-white p-6 sm:p-8 md:p-10 rounded-2xl shadow-2xl border border-gray-100" data-aos="zoom-in" data-aos-duration="700">

            <div class="text-center mb-8">
                <i class="fa-solid fa-user-lock fa-3x text-[var(--primary-color)] mb-3 animate-pulse"></i>
                <h1 class="text-3xl font-bold text-gray-800">Secure Login</h1>
                <p class="text-gray-500 mt-1 text-sm">Sign in to continue to your cart and complete your order.</p>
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

            <form method="POST" action="login.php" class="space-y-6">

                <div class="relative" data-aos="fade-up" data-aos-delay="100">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" placeholder="Email Address" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                </div>

                <div class="relative" data-aos="fade-up" data-aos-delay="200">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Password" required class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent transition">
                </div>

                <button type="submit" class="w-full bg-[var(--primary-color)] text-[var(--text-on-primary)] hover:brightness-110 font-bold py-3 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-lg shadow-[var(--primary-color)]/30" data-aos="fade-up" data-aos-delay="300">
                    <i class="fa-solid fa-sign-in-alt mr-3"></i>
                    Login
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-600">Don't have an account?
                    <a href="register.php" class="text-[var(--primary-color)] font-semibold hover:underline transition duration-300">Register now</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, easing: 'ease-in-out-quad' });
    </script>
</body>
</html>