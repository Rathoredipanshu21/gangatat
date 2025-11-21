<?php
// --- DYNAMIC COLOR CONFIGURATION ---
// This file fetches the colors from the database.

// Include the database connection
include_once 'config/db.php';

// --- Set Default Fallback Colors ---
// These will be used if the database query fails
$primary_color = "#2A4B6F";
$text_on_primary = "#FFFFFF";

// --- Fetch Colors from Database ---
$sql = "SELECT primary_color, text_on_primary FROM site_settings WHERE id = 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Fetch the row
    $row = $result->fetch_assoc();
    $primary_color = $row['primary_color'];
    $text_on_primary = $row['text_on_primary'];
}

// Close the connection
$conn->close();

?>