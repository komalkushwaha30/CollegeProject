<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Promotion System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Segoe UI", sans-serif; }
    body { background: #fff; }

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
      text-decoration: none;
    }
    nav a:hover {
      background: #233554;
      color: #facc15;
    }

    /* Responsive */
    @media(max-width:768px){
      nav ul { flex-direction: column; }
      nav li { width: 100%; }
      nav a { padding: 12px; text-align: center; }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzdIf8wJ6DfviYTjOl8H6IhL1b48fKbK8ILw&s" alt="Logo">
    <div class="contact">(+91) 888 000 0000</div>
  </header>

  <!-- Navigation -->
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

</body>
</html>
