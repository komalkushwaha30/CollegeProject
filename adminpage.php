<?php
session_start();

// Security check: Only allow users with the 'admin' role to access this page.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== 'Yes' || $_SESSION['user_role'] !== 'admin') {
    header("Location: loginfront.php");
    exit();
}

// Database connection
$con = mysqli_connect("localhost", "root", "", "employeemanagement");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch total number of registered employees for the dashboard
$employee_count_query = "SELECT COUNT(*) AS total_employees FROM registration";
$result_employees = mysqli_query($con, $employee_count_query);
$employee_count = 0;
if ($result_employees) {
    $row = mysqli_fetch_assoc($result_employees);
    $employee_count = $row['total_employees'];
}

// Fetch number of promoted employees
$promoted_count_query = "SELECT COUNT(*) AS total_promoted FROM registration WHERE promoted = 1";
$result_promoted = mysqli_query($con, $promoted_count_query);
$promoted_count = 0;
if ($result_promoted) {
    $row = mysqli_fetch_assoc($result_promoted);
    $promoted_count = $row['total_promoted'];
}

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration Dashboard</title>
<style>
/* --- Global Styles --- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f6f3f3;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

a {
    text-decoration: none;
    color: inherit;
}

/* --- Header --- */
header {
    background: #0a192f;
    color: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

header img {
    height: 55px;
}

header .contact {
    font-size: 0.9rem;
    color: #facc15;
}

/* --- Navigation --- */
nav {
    background: #112240;
}

nav ul {
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

nav li {
    margin: 0;
}

nav a {
    display: block;
    padding: 12px 20px;
    color: #fff;
    font-weight: 500;
    transition: all 0.3s;
}

nav a:hover {
    background: #233554;
    color: #facc15;
}

/* --- Main Content & Dashboard Layout --- */
main {
    padding: 40px 20px;
    flex-grow: 1;
}

h2 {
    text-align: center;
    color: #0a192f;
    margin-bottom: 30px;
    font-size: 2.2rem;
    position: relative;
}

/* Underline effect for heading */
h2::after {
    content: '';
    width: 80px;
    height: 3px;
    background: #facc15;
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
}

.admin-dashboard-container {
    max-width: 1000px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    padding: 20px;
}

/* --- Dashboard Card Styling --- */
.admin-card {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    text-align: center;
    flex: 1 1 250px; /* Allows cards to wrap and grow/shrink */
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    display: flex;
    flex-direction: column;
}

.admin-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.admin-card h3 {
    font-size: 1.5rem;
    color: #0a192f;
    margin-bottom: 15px;
}

.admin-card .count {
    font-size: 3rem;
    font-weight: 700;
    color: #facc15;
    margin-bottom: 10px;
}

.admin-card p {
    font-size: 1rem;
    color: #666;
    margin-top: 5px;
    flex-grow: 1; /* Pushes the button to the bottom */
}

.admin-card a {
    display: block;
    margin-top: 20px;
    padding: 12px;
    background: #112240;
    color: #fff;
    border-radius: 5px;
    font-weight: 600;
    transition: background 0.3s;
}

.admin-card a:hover {
    background: #facc15;
    color: #0a192f;
}

/* --- Footer --- */
footer {
    background: #0a192f;
    color: #f1f5f9;
    text-align: center;
    padding: 15px;
    font-size: 0.85rem;
}

/* --- Responsive adjustments for smaller screens --- */
@media(max-width: 768px) {
    .admin-dashboard-container {
        flex-direction: column;
        align-items: center;
    }
    .admin-card {
        flex: 1 1 100%;
        max-width: 400px;
    }
}
</style>
</head>
<body>

<header>
    <img src="images/logo1.png" alt="Logo">
    <div class="contact">(+91) 888 000 0000</div>
</header>

<nav>
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="aboutus.php">About Us</a></li>
        <li><a href="exam.php">Exam</a></li>
        <li><a href="result.php">Result</a></li>
        <li><a href="pramotionfront.php">Promotions</a></li>
        <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == 'Yes') { ?>
            <li><a href="adminpage.php" style="color:#facc15;">Administration</a></li>
            <li><a href="hrmanagement.php">HR Management</a></li>
            <li><a href="emanagement.php">Employee Management</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php } else { ?>
            <li><a href="loginfront.php">Login</a></li>
            <li><a href="registrationfront.php">Registration</a></li>
        <?php } ?>
        <li><a href="feedbackfront.php">Feedback</a></li>
    </ul>
</nav>

<main>
    <h2>Administration Dashboard</h2>
    <div class="admin-dashboard-container">

        <div class="admin-card">
            <h3>Total Employees</h3>
            <div class="count"><?php echo $employee_count; ?></div>
            <p>Number of registered employees</p>
            <a href="emanagement.php">View All Employees</a>
        </div>

        <div class="admin-card">
            <h3>Promoted Employees</h3>
            <div class="count"><?php echo $promoted_count; ?></div>
            <p>Employees who have been promoted</p>
            <a href="hrmanagement.php">Manage Promotions</a>
        </div>

        <div class="admin-card">
            <h3>HR Management</h3>
            <p>Manage employee promotions and records.</p>
            <a href="hrmanagement.php">Go to HR Dashboard</a>
        </div>
        
        <div class="admin-card">
            <h3>Employee Records</h3>
            <p>View, search, and manage all employee data.</p>
            <a href="emanagement.php">Go to Employee Records</a>
        </div>

    </div>
</main>

<?php 
include('footer.php'); 
?>

</body>
</html>