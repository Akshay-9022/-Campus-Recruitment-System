<?php
session_start();

$company = $_GET['company'] ?? '';
$job = $_GET['job'] ?? '';

// Apply logic
if(isset($_POST['apply'])){

    // (optional) data store in session
    $_SESSION['applications'][] = [
        "company" => $company,
        "job" => $job,
        "name" => $_POST['name'],
        "email" => $_POST['email']
    ];

    // 🔥 redirect to success page
    header("Location: success.php?company=$company");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply Job</title>

<link rel="stylesheet" href="style.css">

<style>

/* Background */
body{
    margin:0;
    font-family: Arial;
    background: url('images/bg8.jpg') no-repeat center center/cover;
}

/* Center container */
.main-container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* Glass box */
.form-box{
    width:320px;
    padding:30px;
    border-radius:20px;

    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);

    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    text-align:center;
    color:white;
}

/* Title */
.form-box h2{
    margin-bottom:20px;
}

/* Inputs */
.input-box{
    width:100%;
    padding:12px;
    margin:10px 0;

    border:none;
    outline:none;
    border-radius:25px;

    background:white;
}

/* Apply button */
.apply-btn{
    width:100%;
    padding:10px;
    margin-top:10px;

    border:none;
    border-radius:25px;

    background: linear-gradient(to right, orange, pink);
    color:white;
    cursor:pointer;
}

/* Back button */
.back-btn{
    width:100%;
    padding:10px;
    margin-top:10px;

    border:none;
    border-radius:25px;

    background: linear-gradient(to right, #36d1dc, #5b86e5);
    color:white;
    cursor:pointer;
}

/* Hover */
.apply-btn:hover,
.back-btn:hover{
    transform: scale(1.05);
}

/* Animation */
.form-box{
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform: translateY(30px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

</style>

</head>
<body>

<div class="main-container">

    <div class="form-box">

        <h2>Apply for <?php echo $job; ?> at <?php echo $company; ?></h2>

        <form method="POST">

            <input type="text" name="name" placeholder="Enter Name" class="input-box" required>
            <input type="email" name="email" placeholder="Enter Email" class="input-box" required>

            <button type="submit" name="apply" class="apply-btn">Apply Now</button>

        </form>

        <a href="company_details.php?company=<?php echo $company; ?>">
            <button class="back-btn">← Back to Jobs</button>
        </a>

    </div>

</div>

</body>
</html>