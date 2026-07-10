<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="users-container">
<body class="users-page">




    <script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let input = this.value.toLowerCase();
    let rows = document.querySelectorAll("table tr");

    for (let i = 1; i < rows.length; i++) {
        let id = rows[i].children[0].innerText.toLowerCase();
        let name = rows[i].children[1].innerText.toLowerCase();

        if (id.includes(input) || name.includes(input)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
});
</script>




    <div class="users-box">
       <h2 class="users-title">Registered Users</h2>
       
<input type="text" id="searchInput" placeholder="🔍 Search by ID or Name..." class="search-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            

            <?php
            $result = $conn->query("SELECT * FROM users");

            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                        
                      </tr>";
                      
            }
            ?>
               </table>
               <a href="register.php" class="go-back-btn">Go Back</a>
               
               
        <!-- Go Back Button -->
        <a href="dashboard.php">
            
        </a>
    </div>

</div>