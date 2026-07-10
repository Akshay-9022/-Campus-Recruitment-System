<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title> Apply History</title>

    <style>
       body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(to right, #4facfe, #00f2fe);
}


/* Container */
.container {
    width: 85%;
    margin: 50px auto;
    padding: 20px;
    border-radius: 15px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
}

/* Table */
.styled-table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 10px;
}

/* Header */
.styled-table th {
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 12px;
}

/* Data */
.styled-table td {
    padding: 10px;
    text-align: center;
    color: #333;
}

/* Row animation */
.styled-table tr {
    transition: all 0.3s ease;
}

/* Hover effect */
.styled-table tr:hover {
    background: rgba(255,255,255,0.4);
    transform: scale(1.02);
}

/* Click effect */
.styled-table tr:active {
    transform: scale(0.98);
    background: #d0ebff;
}

/* Alternate rows */
.styled-table tr:nth-child(even) {
    background: rgba(255,255,255,0.2);
}

/* Title */
h2 {
    text-align: center;
    color: white;
}

/* Button */
.btn {
    margin-top: 15px;
    float: right;
    padding: 8px 15px;
    border-radius: 20px;
    border: none;
    background: #43e97b;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #28a745;
    transform: scale(1.05);
}
.styled-table {
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
.back-btn {
    position: fixed;
    bottom: 25px;
    left: 25px;
    padding: 12px 22px;
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
    color: white;
    border-radius: 30px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: 0.3s;
}

/* Hover effect 🔥 */
.back-btn:hover {
    transform: scale(1.1);
    background: linear-gradient(45deg, #36d1dc, #5b86e5);
}

    </style>
</head>

<body>

<h2> Apply History 📋 </h2>

<table>
    <table class="styled-table">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Company</th>
        <th>Job</th>
    </tr>

    <?php
    if(isset($_SESSION['applications'])){
        foreach($_SESSION['applications'] as $app){
            echo "<tr>
                <td>{$app['name']}</td>
                <td>{$app['email']}</td>
                <td>{$app['company']}</td>
                <td>{$app['job']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No applications found</td></tr>";
    }
    ?>
</table>

<!-- Button (same as before) -->
<a href="companies.php?company=<?php echo $_GET['company'] ?? ''; ?>">
   
   <a href="companies.php" class="back-btn">⬅ Back to Jobs</a>
</a>

</body>
</html>