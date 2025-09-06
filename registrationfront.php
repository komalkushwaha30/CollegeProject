<?php
session_start();
$message = "";

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name          = $_POST['name'];
    $fname         = $_POST['fname'];
    $eno           = $_POST['eno'];
    $dob           = $_POST['dob'];
    $sex           = $_POST['sex'];
    $cno           = $_POST['cno'];
    $eid           = $_POST['eid'];
    $pwd           = $_POST['pwd'];
    $address       = $_POST['address'];
    $qualification = $_POST['qualification'];
    $designation   = $_POST['designation'];

    // IMPORTANT: Hash the password before storing it
    $hashed_password = password_hash($pwd, PASSWORD_DEFAULT);

    $con = mysqli_connect("localhost", "root", "", "employeemanagement");
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Use a prepared statement to prevent SQL injection
    $stmt = $con->prepare("INSERT INTO registration 
        (name, fname, eno, dob, sex, cno, eid, pwd, address, qualification, designation) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Bind parameters to the statement
    $stmt->bind_param("sssssssssss", $name, $fname, $eno, $dob, $sex, $cno, $eid, $hashed_password, $address, $qualification, $designation);

    if ($stmt->execute()) {
        $message = "✅ Registration Successful!";
    } else {
        $message = "❌ Failed: " . $stmt->error;
    }
    
    $stmt->close();
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Registration</title>
<style>
/* ... (Your CSS remains the same) ... */
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #fff;
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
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
    max-width: 800px; 
    margin: auto;
}
form {
    background: #f6f3f3ff;
    padding: 100px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
form h2 {
    text-align: center;
    color: #0a192f;
    margin-bottom: 20px;
}
label { font-weight: bold; margin: 10px 0 5px; display: block; color: #0a192f; }
input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
.radio-group { display: flex; gap: 15px; margin-bottom: 15px; }
button {
    width: 100%;
    padding: 12px;
    background: #0a192f;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s, color 0.3s;
}
button:hover {
    background: #facc15;
    color: #0a192f;
}
.message { text-align: center; margin-bottom: 15px; font-weight: bold; color: green; }
.error { color: red; }
footer {
    background: #0a192f;
    color: #f1f5f9;
    text-align: center;
    padding: 15px;
    font-size: 0.85rem;
}
@media(max-width: 600px) {
    main { padding: 20px 15px; }
    .radio-group { flex-direction: column; }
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
            <li><a href="adminpage.php">Administration</a></li>
            <li><a href="hrmanagement.php">HR Management</a></li>
            <li><a href="emanagement.php">Employee Management</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php } else { ?>
            <li><a href="loginfront.php">Login</a></li>
            <li><a href="registrationfront.php" style="color:#facc15;">Registration</a></li>
        <?php } ?>
        <li><a href="feedbackfront.php">Feedback</a></li>
    </ul>
</nav>

<main>
    <form method="POST" action="">
        <h2>Registration Form</h2>
        <?php if ($message) echo "<div class='message'>$message</div>"; ?>

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Father Name</label>
        <input type="text" name="fname" required>

        <label>Enrollment No.</label>
        <input type="text" name="eno">

        <label>Date of Birth</label>
        <input type="date" name="dob">

        <label>Sex</label>
        <div class="radio-group">
            <label><input type="radio" name="sex" value="Male"> Male</label>
            <label><input type="radio" name="sex" value="Female"> Female</label>
        </div>

        <label>Contact No.</label>
        <input type="text" name="cno">

        <label>Email</label>
        <input type="email" name="eid" required>

        <label>Password</label>
        <input type="password" name="pwd" required>

        <label>Address</label>
        <input type="text" name="address">

        <label>Qualification</label>
        <select name="qualification">
            <option value="">-- Select --</option>
            <option value="Matrix">Matrix</option>
            <option value="High School">High School</option>
            <option value="Graduate">Graduate</option>
            <option value="Post Graduate">Post Graduate</option>
            <option value="PHD">PHD</option>
            <option value="Other">Other</option>
        </select>

        <label>Designation</label>
        <select name="designation">
            <option value="">-- Select --</option>
            <option value="Trainee">Trainee</option>
            <option value="S/w Developer">S/w Developer</option>
            <option value="S/w Programmer">S/w Programmer</option>
            <option value="Data Analyst">Data Analyst</option>
            <option value="IT Department">IT Department</option>
            <option value="HR Department">HR Department</option>
            <option value="Manager">Manager</option>
            <option value="Recepnist">Recepnist</option>
        </select>

        <button type="submit">Submit</button>
    </form>
</main>

</body>
</html>
<?php include('footer.php'); ?>