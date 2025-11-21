<?php
// --- ADMIN COLOR SETTINGS PANEL ---

// Include the database connection
include_once '../config/db.php';

$message = ""; // To store success/error messages

// --- CHECK IF FORM IS SUBMITTED (SAVE NEW COLORS) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_colors'])) {
    
    // Get new colors from the form
    $new_primary = $_POST['primary_color'];
    $new_text = $_POST['text_on_primary'];

    // --- Update the database ---
    // We use a prepared statement to prevent SQL injection
    // We are always updating the row with id = 1
    $stmt = $conn->prepare("UPDATE site_settings SET primary_color = ?, text_on_primary = ? WHERE id = 1");
    
    // Bind parameters: "ss" means two string parameters
    $stmt->bind_param("ss", $new_primary, $new_text);

    // Execute the statement
    if ($stmt->execute()) {
        $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg" role="alert">
                      <strong class="font-bold">Success!</strong>
                      <span class="block sm:inline"> Colors updated successfully.</span>
                    </div>';
    } else {
        $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg" role="alert">
                      <strong class="font-bold">Error!</strong>
                      <span class="block sm:inline"> Could not update colors: ' . $conn->error . '</span>
                    </div>';
    }
    
    // Close the statement
    $stmt->close();
}


// --- GET CURRENT COLORS TO DISPLAY IN PICKERS ---
$sql_get = "SELECT primary_color, text_on_primary FROM site_settings WHERE id = 1";
$result_get = $conn->query($sql_get);

// --- START: ERROR HANDLING FIX ---
// This new block safely checks the database result before using it.

if ($result_get === false) {
    // FIX 1: The query itself failed (e.g., table doesn't exist)
    // This stops the "Call to a member function on bool" error.
    $message .= '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg" role="alert">
                  <strong class="font-bold">Database Query Error!</strong>
                  <span class="block sm:inline"> Could not fetch current colors. Error: ' . htmlspecialchars($conn->error) . '</span>
                  <br><small>Please ensure the `site_settings` table and columns (`primary_color`, `text_on_primary`) exist.</small>
                </div>';
    
    // Set default values to prevent the page from breaking
    $primary_color = "#FF0000"; // Red to show error
    $text_on_primary = "#FFFFFF";

} else if ($result_get->num_rows == 0) {
    // FIX 2: The query worked, but no row with id=1 was found.
    // This stops errors about "array offset on null".
    $message .= '<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg" role="alert">
                  <strong class="font-bold">Missing Data!</strong>
                  <span class="block sm:inline"> No settings row found (id=1). Please run the initial INSERT SQL command.</span>
                </div>';

    // Set default values
    $primary_color = "#000000";
    $text_on_primary = "#FFFFFF";

} else {
    // SUCCESS: Query worked and found data
    $current_colors = $result_get->fetch_assoc();
    $primary_color = $current_colors['primary_color'];
    $text_on_primary = $current_colors['text_on_primary'];
}
// --- END: ERROR HANDLING FIX ---


// Close the main connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Color Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Style for the color picker labels */
        .color-picker-label {
            position: relative;
            display: flex;
            align-items: center;
            border: 1px solid #D1D5DB; /* gray-300 */
            border-radius: 0.5rem; /* rounded-lg */
            overflow: hidden;
            width: 200px;
        }
        /* The native color picker */
        .color-picker-input {
            width: 4rem; /* w-16 */
            height: 3rem; /* h-12 */
            padding: 0;
            border: none;
            cursor: pointer;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-color: transparent;
        }
        /* Match padding and borders for webkit */
        input[type="color"]::-webkit-color-swatch-wrapper {
            padding: 0;
        }
        input[type="color"]::-webkit-color-swatch {
            border: none;
            border-radius: 0;
        }
        /* Match for firefox */
        input[type="color"]::-moz-color-swatch {
            border: none;
            border-radius: 0;
        }
        .color-picker-text {
            font-size: 0.875rem; /* text-sm */
            font-weight: 500; /* medium */
            color: #4B5563; /* gray-600 */
            padding-left: 0.75rem; /* pl-3 */
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-xl">
        <h1 class="text-3xl font-bold text-gray-800 text-center mb-2">Site Color Settings</h1>
        <p class="text-gray-500 text-center mb-6">Choose the main color combination for the website.</p>

        <?php if (!empty($message)): ?>
            <div class="mb-6">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="theme.php" method="POST" class="space-y-6">
            <div>
                <label for="primary_color" class="block text-sm font-semibold text-gray-700 mb-2">Primary Color</label>
                <div class="color-picker-label">
                    <input type="color" id="primary_color" name="primary_color" 
                           class="color-picker-input" 
                           value="<?php echo htmlspecialchars($primary_color); ?>">
                    <span class="color-picker-text" id="primary_text"><?php echo htmlspecialchars($primary_color); ?></span>
                </div>
                <p class="text-xs text-gray-500 mt-2">This is the main background color for the top bar and active links.</p>
            </div>

            <div>
                <label for="text_on_primary" class="block text-sm font-semibold text-gray-700 mb-2">Text on Primary</label>
                <div class="color-picker-label">
                    <input type="color" id="text_on_primary" name="text_on_primary" 
                           class="color-picker-input" 
                           value="<?php echo htmlspecialchars($text_on_primary); ?>">
                    <span class="color-picker-text" id="text_on_primary_text"><?php echo htmlspecialchars($text_on_primary); ?></span>
                </div>
                <p class="text-xs text-gray-500 mt-2">This is the text color used on top of the primary color (e.g., in the top bar).</p>
            </div>

            <div>
                <button type="submit" name="save_colors" 
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-300"
                        style="background-color: <?php echo htmlspecialchars($primary_color); ?>; color: <?php echo htmlspecialchars($text_on_primary); ?>;">
                    Save Settings
                </button>
            </div>
        </form>
    </div>

    <script>
        // Script to update the text field as the color picker changes
        const primaryInput = document.getElementById('primary_color');
        const primaryText = document.getElementById('primary_text');
        
        const textInput = document.getElementById('text_on_primary');
        const textText = document.getElementById('text_on_primary_text');

        primaryInput.addEventListener('input', (event) => {
            primaryText.textContent = event.target.value.toUpperCase();
        });

        textInput.addEventListener('input', (event) => {
            textText.textContent = event.target.value.toUpperCase();
        });
    </script>
</body>
</html>