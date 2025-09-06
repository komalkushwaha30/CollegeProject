<?php
session_start();
$message = "";

// Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the keys exist in the $_POST array to avoid warnings
    if (isset($_POST['eid']) && isset($_POST['pwd'])) {
        $con = mysqli_connect("localhost", "root", "", "employeemanagement");
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $email = $_POST['eid'];
        $password = $_POST['pwd'];

        // --- Hardcoded Admin Credentials ---
        $admin_email = 'admin@gmail.com';
        $admin_password = 'admin';

        // Check for hardcoded admin login
        if ($email === $admin_email && $password === $admin_password) {
            $_SESSION['logged_in'] = 'Yes';
            $_SESSION['user_role'] = 'admin'; // Set the admin role
            header("Location: adminpage.php");
            exit();
        }

        // Check for regular user login (existing logic)
        $stmt = $con->prepare("SELECT pwd FROM registration WHERE eid = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['pwd'])) {
                $_SESSION['logged_in'] = 'Yes';
                $_SESSION['user_role'] = 'employee'; // Set the employee role
                $_SESSION['user_email'] = $email;
                header("Location: home.php");
                exit();
            } else {
                $message = "Invalid Password!";
            }
        } else {
            $message = "User not found!";
        }

        $stmt->close();
        mysqli_close($con);
    } else {
        $message = "Please enter both email and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Employee Management</title>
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

/* Header */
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

/* Navigation */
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

/* Main Login Form */
main {
    flex: 1;
    padding: 40px 20px;
    max-width: 400px;
    margin: auto;
}
fieldset {
    border: 2px solid #ddd;
    padding: 25px;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
legend {
    font-weight: bold;
    font-size: 1.4rem;
    color: #0a192f;
    padding: 0 10px;
}
h4 {
    margin: 10px 0 20px;
    font-weight: normal;
    color: #334155;
}
.form-group { margin-bottom: 20px; }
label { font-weight: bold; margin-bottom: 6px; display: block; color: #0a192f; }
input[type="text"], input[type="password"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-top: 5px;
}
button {
    margin-top: 15px;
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
.error {
    color: red;
    margin-bottom: 15px;
    text-align: center;
}

/* Footer */
footer {
    background: #0a192f;
    color: #f1f5f9;
    text-align: center;
    padding: 15px;
    font-size: 0.85rem;
}

/* Responsive */
@media(max-width: 600px) {
    main { padding: 20px 15px; }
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
            <li><a href="loginfront.php" style="color:#facc15;">Login</a></li>
            <li><a href="registrationfront.php">Registration</a></li>
        <?php } ?>
        <li><a href="feedbackfront.php">Contact Us</a></li>
    </ul>
</nav>

<main>
    <fieldset>
        <legend>Login Here</legend>
        <?php if (!empty($message)) echo "<div class='error'>$message</div>"; ?>
        <h4>Enter your credentials to login</h4>
        <form method="post" action="">
            <div class="form-group">
                <label for="login_name">Username / Email</label>
                <input type="text" id="login_name" name="eid" placeholder="Enter your Username or Email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="pwd" placeholder="Enter your Password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </fieldset>
</main>
</body>
</html>