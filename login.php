<?php session_start(); 
include 'conn.php'; ?>
<!DOCTYPE html>
<html>
<head>
<style>
body {font-family: Arial; background:#222; color:white;}
form {background:white; color:black; padding:20px; width:300px; margin:auto; margin-top:100px; border-radius:10px;}
input, button {width:100%; padding:10px; margin:5px 0;}
button {background:#333; color:white; border:none;}
</style>
</head>
<body>
<form method="POST">
<h2>Login</h2>
<input type="email" name="username" required>
<input type="password" name="password" required>
<button name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
$res=$conn->query("SELECT * FROM users WHERE username='$_POST[username]'");
$user=$res->fetch_assoc();

if($user && password_verify($_POST['password'],$user['password'])){
$_SESSION['user']=$user;

if($user['role']=='admin') header("Location: admin.php");
else header("Location: user.php");
} else echo "Invalid login";
}
?>
</body>
</html>