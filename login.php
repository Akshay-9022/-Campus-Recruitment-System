<?php include 'db.php'; session_start(); ?>
<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Login 🔑</h2>

    <form method="POST">
        <input type="email" name="email" placeholder=" 📧 Enter Email" required>
        <input type="password" name="password" placeholder="🔒 Enter Password" required>
        <button name="login">Login</button>
        
    </form>

   <p class="register-link">
    New user ? <a href="register.php">Register</a>
</p>
<p>
   
  
</div>
<body class="login-bg">

<?php
if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];

$result=$conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if($result->num_rows>0){
$_SESSION['user']=$email;
header("Location: dashboard.php");
}else{
echo "<p style='color:red;'>Login Failed</p>";
}
}
?>
