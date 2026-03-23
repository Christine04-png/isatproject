<?php
session_start();
include 'conn.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if session exists
    if (!isset($_SESSION['user'])) {
        die("User not logged in.");
    }

    $user = $_SESSION['user'];

    // Prevent undefined errors
    $msg = $_POST['message'] ?? '';
    $lat = $_POST['lat'] ?? '';
    $long = $_POST['long'] ?? '';

    // Validate (message required, location optional)
    if (empty($msg)) {
        die("Missing data. Please fill the message.");
    }

    // If location not provided, set defaults or handle accordingly
    if (empty($lat) || empty($long)) {
        $lat = '0'; // or null, depending on your DB
        $long = '0';
    }

    // FIXED: use ['id']
    $user_id = $user['id'];

    $stmt = $conn->prepare("INSERT INTO reports(user_id, message, latitude, longitude) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $msg, $lat, $long);

    if ($stmt->execute()) {
        echo "✅ Report Sent Successfully!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

} else {
    echo "Invalid access.";
}
?>