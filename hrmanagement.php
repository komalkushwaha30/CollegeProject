<?php
session_start();
$message = "";

// Security check: If the user is not logged in, redirect them to the login page.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== 'Yes') {
    header("Location: loginfront.php");
    exit();
}

// Database connection
$con = mysqli_connect("localhost", "root", "", "employeemanagement");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- Promotion Logic (Handle a promote request) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['promote_id'])) {
    $promote_id = $_POST['promote_id'];

    // Use a prepared statement to securely update the 'promoted' status
    $stmt = $con->prepare("UPDATE registration SET promoted = 1 WHERE id = ?");
    $stmt->bind_param("i", $promote_id);

    if ($stmt->execute()) {
        $message = "✅ Employee with ID " . htmlspecialchars($promote_id) . " has been successfully promoted!";
    } else {
        $message = "❌ Failed to promote employee: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all registered employees from the database, ordered by name
$sql = "SELECT * FROM registration ORDER BY name ASC";
$result = mysqli_query($con, $sql);

if (!$result) {
    die("Error retrieving data: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HR Management</title>
<style>
/* --- General Styles (same as your existing CSS) --- */
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f6f3f3ff;
    color: #333;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
a { text-decoration: none; color: inherit; }
header {
    background: #0a192f;
    color: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
header img { height: 55px; }
header .contact { font-size: 0.9rem; color: #facc15; }
nav {
    background: #112240;
}
nav ul {
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}
nav li { margin: 0; }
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
main {
    padding: 40px 20px;
    flex-grow: 1;
}
footer {
    background: #0a192f;
    color: #f1f5f9;
    text-align: center;
    padding: 15px;
    font-size: 0.85rem;
}
/* --- Table Specific Styles --- */
.hr-table-container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow-x: auto; /* For responsiveness on small screens */
}
.hr-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.hr-table th, .hr-table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
    white-space: nowrap;
}
.hr-table th {
    background-color: #0a192f;
    color: #fff;
    font-weight: 600;
}
.hr-table tr:nth-child(even) {
    background-color: #f9f9f9;
}
.hr-table tr:hover {
    background-color: #f1f1f1;
}
h2 {
    text-align: center;
    color: #0a192f;
    margin-bottom: 20px;
}
.promote-btn {
    background-color: #facc15;
    color: #0a192f;
    border: none;
    padding: 8px 12px;
    text-align: center;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}
.promote-btn:hover {
    background-color: #eab308;
}
.promoted-status {
    color: #22c55e;
    font-weight: 700;
}
.message { text-align: center; margin-bottom: 15px; font-weight: bold; }
.message.success { color: #16a34a; }
.message.error { color: #dc2626; }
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
            <li><a href="adminpage.php">Administration</a></li>
            <li><a href="hrmanagement.php" style="color:#facc15;">HR Management</a></li>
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
    <h2>HR Management Dashboard</h2>
    <?php if ($message) echo "<div class='message " . (strpos($message, '✅') !== false ? 'success' : 'error') . "'>$message</div>"; ?>
    <div class="hr-table-container">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="hr-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Employee No.</th>
                        <th>Email</th>
                        <th>Designation</th>
                        <th>Promotion Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['eno']); ?></td>
                        <td><?php echo htmlspecialchars($row['eid']); ?></td>
                        <td><?php echo htmlspecialchars($row['designation']); ?></td>
                        <td>
                            <?php if ($row['promoted'] == 1): ?>
                                <span class="promoted-status">Promoted</span>
                            <?php else: ?>
                                Not Promoted
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['promoted'] != 1): ?>
                                <form method="POST" action="hrmanagement.php">
                                    <input type="hidden" name="promote_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                    <button type="submit" class="promote-btn">Promote</button>
                                </form>
                            <?php else: ?>
                                <span style="color: #6b7280;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; font-style: italic;">No employees have been registered yet.</p>
        <?php endif; ?>
    </div>
</main>

<?php 
mysqli_close($con);
include('footer.php'); 
?>

</body>
</html>