

<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-box">
    <h1>Register 📝</h1>

    <form method="POST">
       
       <input type="text" name="name" placeholder="👤 Enter Name" required><br>
        <input type="email" name="email" placeholder="📧 Enter Email" required><br>
        <input type="password" name="password" placeholder="🔒 Enter Password" required><br>
        
        

        <button type="submit" name="submit">Register</button>
        <br><br>



       <button onclick="goHome()">🏠 Back to Home</button>
       <script>
    function goHome(){
  window.location.href = "index.php";
    }
    </script>

 </form>
 

    <p class="login-link">
    Already have an account ? 
    <a href="login.php">Login</a>
</a>
</p>
 <a href="contact_details.php">
  <button style="padding:10px 20px; border:none; border-radius:5px; background:#222; color:#fff; cursor:pointer;">
    Contact Us 📞
  </button>




<div class="register-box">
   
</div>

<a href="users.php" class="view-users-btn">View Users</a>


   <?php
$name = $email = $password = "";

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");

    echo "<p class='success'>🎉 Registered Successfully!</p>";

    // Clear form
    $name = $email = $password = "";
}
?>