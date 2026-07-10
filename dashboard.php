

<?php session_start(); ?>
<link rel="stylesheet" href="style.css">

<div class="dashboard-box">
    <h2 class="login-success">✅ Login Successful</h2>
    <p>Welcome <?php echo $_SESSION['user']; ?></p>
    
   
   
<a href="companies.php">
  <button>View Companies</button>
</a>
</a>
<body class="dashboard-bg">
  

  <a href="logout.php"><button class="logout-btn">Logout</button></a>
  
</div>
