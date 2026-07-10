
<style>
body{
  font-family: Arial;
  background: linear-gradient(45deg, #e0eafc, #cfdef3);
}

/* TABLE COMPACT */
table{
  width: 60%;
  margin: 20px auto;
  border-collapse: collapse;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  border-radius: 8px;
  overflow: hidden;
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
    font-size: 10px;
    font-weight: bold;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    transition: 0.3s;
}

/* Hover effect 🔥 */
.back-btn:hover {
    transform: scale(1.1);
    background: linear-gradient(45deg, #36d1dc, #5b86e5);
}
th{
  background: #333;
  color: white;
  padding: 8px;
  font-size: 14px;
}

td{
  padding: 6px;
  font-size: 13px;
  text-align: center;
}

/* ROW HOVER */
tr:hover td{
  background: #f2f2f2;
  transition: 0.3s;
}

/* APPLY BUTTON */
.apply-btn{
  background: white;
  color: black;;
  padding: 5px 10px;
  font-size: 12px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: 0.3s;
}

.apply-btn:hover{
  background: #00acf0;
  transform: scale(1.05);
}


</style>

<?php
$company = $_GET['company'];
?>

<h2 style="text-align:center;">
  <?php echo $company; ?> - Job Openings
</h2>


<?php
if(isset($_GET['company'])){
  $company = $_GET['company'];
} else {
  $company = "Company";
}


/* COMPANY-WISE JOBS */
if($company == "Infosys"){
  $jobs = [
    "Systems Engineer",
    "Associate Consultant",
    "Java Developer",
    "Frontend Developer",
    "Testing Engineer",
    "Support Engineer",
    "Data Analyst",
    "Cloud Engineer",
    "UI Developer",
    "Business Analyst"
  ];
}
else if($company == "TCS"){
  $jobs = [
    "Assistant System Engineer",
    "Software Developer",
    "Web Developer",
    "QA Tester",
    "Network Engineer",
    "Backend Developer",
    "Database Admin",
    "IT Support",
    "Security Analyst",
    "Full Stack Developer"
  ];
}
else if($company == "Wipro"){
  $jobs = [
    "Project Engineer",
    "Software Developer",
    "Java Developer",
    "Frontend Developer",
    "Automation Tester",
    "System Admin",
    "Cloud Support",
    "Technical Analyst",
    "Data Engineer",
    "Support Executive"
  ];
}
?>
<table>
<tr>
  <th>Job Role</th>
  <th>Apply</th>
</tr>

<?php
foreach($jobs as $job){
  echo "<tr>
    <td>$job</td>
    <td>
      <a href='apply.php?company=$company&job=$job'>
        <button class='apply-btn'>Apply</button>
      </a>
    </td>
  </tr>";
}
?>
</table>



<style>
body{
  background-image: url('images/bg.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 100vh;
  margin: 0;
}
.history-btn{
  background: #6c63ff;
  color: white;
  padding: 6px 15px;
  border-radius: 20px;
  border: none;
  cursor: pointer;
  transition: 0.3s;
}

.history-btn:hover{
  background: #4b47c4;
  transform: scale(1.05);
}
</style>
<br><br>

<div style="text-align:center;">
 <a href="companies.php" class="back-btn">⬅ Back to Companies</a>
  </a>
</div>

