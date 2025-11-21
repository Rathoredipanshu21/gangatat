<?php
// Start the session if it's not already started
session_start();

// 1. Unset all session variables associated with the user.
// This clears any specific user data like user_id and user_name.
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);

// 2. Destroy the entire session.
// This deletes the session file on the server.
session_destroy();

// 3. Clear the session cookie (optional but recommended).
// This ensures the browser doesn't try to use an old session ID.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Set a success message to be displayed on the login page.
$_SESSION['success_message'] = "You have been successfully logged out. Come back soon!";

// 5. Redirect the user to the login page.
// Change 'login.php' to 'index.php' if you prefer to redirect to the homepage.
header("Location: login.php");
exit;
?>