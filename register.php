<?php
include "db.php";

if(isset($_POST['register'])){

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users(fullname,username,email,password)
VALUES('$fullname','$username','$email','$hashed_password')";

if($conn->query($sql)){
$success = "Registration successful! You can login.";
}else{
$error = "Username already exists.";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<style>

/* PAGE BACKGROUND */

body{
font-family:Arial;
background:linear-gradient(135deg,#1b5e20,#66bb6a);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

/* REGISTER CARD */

.container{
background:white;
padding:40px;
width:360px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
text-align:center;
}

/* TITLE */

h2{
margin-bottom:20px;
color:#1b5e20;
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

/* REGISTER BUTTON */

button{
width:100%;
padding:12px;
background:#2e7d32;
color:white;
border:none;
border-radius:6px;
font-size:15px;
cursor:pointer;
}

button:hover{
background:#1b5e20;
}

/* MESSAGES */

.message{
text-align:center;
margin-bottom:10px;
}

.success{
color:#2e7d32;
}

.error{
color:#c62828;
}

/* LOGIN LINK */

.login-link{
margin-top:15px;
font-size:14px;
}

.login-link a{
color:#2e7d32;
text-decoration:none;
font-weight:bold;
}

.login-link a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<?php
if(isset($success)){
echo "<p class='message success'>$success</p>";
}

if(isset($error)){
echo "<p class='message error'>$error</p>";
}
?>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<div class="login-link">
Already registered? <a href="login.php">Login</a>
</div>

</div>

</body>
</html>