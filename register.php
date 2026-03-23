<?php 
include 'conn.php';
 ?>
<!DOCTYPE html>
<html>
<head>
<style>
body {font-family: Arial; background: linear-gradient(to right, #ff416c, #ff4b2b); color:white;}
form {background:white; color:black; padding:20px; width:300px; margin:auto; margin-top:100px; border-radius:10px;}
input, button {width:100%; padding:10px; margin:5px 0;}
button {background:#ff416c; color:white; border:none;}
</style>
</head>
<body>
<form method="POST">
<h2>Register</h2>
<input type="email" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role">
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
<button name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){
$username=$_POST['username'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);
$role=$_POST['role'];
$conn->query("INSERT INTO users(username,password,role) VALUES('$username','$password','$role')");
echo "Registered!";
}
?>
</body>
</html>