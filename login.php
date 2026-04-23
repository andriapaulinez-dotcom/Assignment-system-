<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if($result->num_rows > 0){

$row = $result->fetch_assoc();

if(password_verify($password,$row['password'])){

$_SESSION['username']=$row['username'];

header("Location: dashboard.php");

}else{

$error="Incorrect password";

}

}else{

$error="User not found";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Inventory Login</title>

<style>

/* PAGE BACKGROUND */

body{
font-family:Arial;
background:linear-gradient(135deg,#00B496,#6ACCBC);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

/* LOGIN CARD */

.container{
background:white;
padding:40px;
width:340px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
text-align:center;
}

/* TITLE */

h2{
margin-bottom:20px;
color:black;
}

/* INPUT FIELDS */

input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
font-size:14px;
}

/* LOGIN BUTTON */

button{
width:100%;
padding:12px;
background:#158FAD;
color:white;
border:none;
border-radius:6px;
font-size:15px;
cursor:pointer;
}

button:hover{
background:grey;
}

/* ERROR MESSAGE */

.error{
color:red;
margin-bottom:10px;
}

/* REGISTER LINK */

.register{
margin-top:15px;
font-size:14px;
}

.register a{
color:blue;
text-decoration:none;
font-weight:bold;
}

.register a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

<h2>Inventory System Login</h2>

<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

<div class="register">
Dont have an account? <a href="register.php">Create Account</a>
</div>

</div>

</body>
</html>