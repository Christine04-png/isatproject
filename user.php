<?php 
session_start(); 
include 'conn.php'; ?>
<!DOCTYPE html>
<html>
<head>
<style>
body {font-family: Arial; background:#f0f2f5;}
.container {width:400px; margin:auto; margin-top:50px; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px gray;}
textarea, button {width:100%; padding:10px; margin:10px 0;}
button {background:#28a745; color:white; border:none;}
</style>
</head>
<body>
<div class="container">
<h2>Send Emergency Report</h2>
<form method="POST" action="save_report.php">
    <textarea name="message" placeholder="Describe emergency" required></textarea>
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="long" id="long">
    <button type="submit" id="sendBtn">Send Report</button>
</form>

<script>
const sendBtn = document.getElementById('sendBtn');
const latInput = document.getElementById('lat');
const longInput = document.getElementById('long');

// Button is enabled by default - location is optional
sendBtn.disabled = false;

// Try to get current position (optional)
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(position) {
            latInput.value = position.coords.latitude;
            longInput.value = position.coords.longitude;
            // Optional: Show success message
            console.log("Location obtained successfully.");
        },
        function(error) {
            // Location failed, but button remains enabled
            console.log("Location access failed, but you can still send the report.");
        }
    );
} else {
    // No geolocation support, but button remains enabled
    console.log("Geolocation not supported, but you can still send the report.");
}
</script>
</body>
</html>