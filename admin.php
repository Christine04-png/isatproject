<?php 
session_start();
 include 'conn.php';
$res=$conn->query("SELECT reports.*, users.username FROM reports JOIN users ON users.id=reports.user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {font-family: Arial; background:#111; color:white;}
table {width:90%; margin:auto; background:white; color:black; border-collapse:collapse;}
th, td {padding:10px; border:1px solid #ddd;}
a {color:red;}
</style>
</head>
<body>
<h2 style="text-align:center;">Admin Dashboard</h2>
<table>
<tr>
<th>User</th>
<th>Message</th>
<th>Location</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['message']; ?></td>
<td>
<a href="https://maps.google.com/?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" target="_blank">Map</a>
</td>
<td><?php echo $row['status']; ?></td>
<td><a href="update.php?id=<?php echo $row['id']; ?>">Respond</a></td>
</tr>
<?php } ?>

</table>
</body>
</html>