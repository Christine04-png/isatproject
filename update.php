<?php
session_start();
include 'conn.php';

// Check if admin (add your own check here, e.g., if (!isset($_SESSION['admin'])) { die("Access denied."); }

if (!isset($_GET['id'])) {
    die("Invalid report ID.");
}

$id = $_GET['id'];

// Fetch report details
$stmt = $conn->prepare("SELECT reports.*, users.username FROM reports JOIN users ON users.id=reports.user_id WHERE reports.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();

if (!$report) {
    die("Report not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = $_POST['status'] ?? '';
    $response = $_POST['response'] ?? '';

    if (!empty($status)) {
        $update_stmt = $conn->prepare("UPDATE reports SET status = ?, response = ? WHERE id = ?");
        $update_stmt->bind_param("ssi", $status, $response, $id);
        if ($update_stmt->execute()) {
            echo "<script>alert('Report updated successfully!'); window.location='admin.php';</script>";
        } else {
            echo "Error updating report: " . $update_stmt->error;
        }
    } else {
        echo "Status is required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {font-family: Arial; background:#f0f2f5;}
.container {width:600px; margin:auto; margin-top:50px; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px gray;}
textarea, select, button {width:100%; padding:10px; margin:10px 0;}
button {background:#28a745; color:white; border:none;}
</style>
</head>
<body>
<div class="container">
<h2>Respond to Report</h2>
<p><strong>User:</strong> <?php echo htmlspecialchars($report['username']); ?></p>
<p><strong>Message:</strong> <?php echo htmlspecialchars($report['message']); ?></p>
<p><strong>Location:</strong> <a href="https://maps.google.com/?q=<?php echo $report['latitude']; ?>,<?php echo $report['longitude']; ?>" target="_blank">View on Map</a></p>
<p><strong>Current Status:</strong> <?php echo htmlspecialchars($report['status']); ?></p>

<form method="POST">
    <label>Update Status:</label>
    <select name="status" required>
        <option value="">Select Status</option>
        <option value="Pending" <?php if ($report['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
        <option value="In Progress" <?php if ($report['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
        <option value="Resolved" <?php if ($report['status'] == 'Resolved') echo 'selected'; ?>>Resolved</option>
        <option value="Closed" <?php if ($report['status'] == 'Closed') echo 'selected'; ?>>Closed</option>
    </select>

    <label>Response (optional):</label>
    <textarea name="response" placeholder="Add a response message"><?php echo htmlspecialchars($report['response'] ?? ''); ?></textarea>

    <button type="submit">Update Report</button>
</form>
<a href="admin.php">Back to Dashboard</a>
</div>
</body>
</html>