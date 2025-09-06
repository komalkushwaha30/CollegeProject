<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Promotion Form</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f9fafb;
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
    /* Main Section */
    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
      background: url("images/promotion.jpg") no-repeat center center/cover;
    }
    fieldset {
      width: 100%;
      max-width: 600px;
      background: rgba(255,255,255,0.95);
      padding: 25px;
      border: 2px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    legend {
      font-size: 22px;
      font-weight: bold;
      color: #0a192f;
      padding: 0 10px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
      color: #0a192f;
    }
    input[type="text"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    button {
      background: #facc15; /* Yellow */
      color: #0a192f;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.3s, transform 0.2s;
    }
    button:hover {
      background: #ffe066;
      transform: scale(1.05);
    }

    /* Footer */
    footer {
      background: #0a192f;
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 14px;
      margin-top: auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
      }
      nav ul { flex-direction: column; }
    }
  </style>
</head>
<body>

  <!-- Header -->
<!-- Header -->
<header>
  <img src="images/logo1.png" alt="Logo">
  <div class="contact">(+91) 888 000 0000</div>
</header>

<!-- Navigation -->
<nav>
  <ul>
    <li><a href="home.php">Home</a></li>
    <li><a href="aboutus.php">About Us</a></li>
    <li><a href="exam.php">Exam</a></li>
    <li><a href="result.php">Result</a></li>
    <li><a href="pramotionfront.php" style="color:#facc15;">Promotions</a></li>
    <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == 'Yes') { ?>
      <li><a href="adminpage.php">Administration</a></li>
      <li><a href="hrmanagement.php">HR Management</a></li>
      <li><a href="emanagement.php">Employee Management</a></li>
      <li><a href="logout.php">Logout</a></li>
    <?php } else { ?>
      <li><a href="loginfront.php" >Login</a></li>
      <li><a href="registrationfront.php">Registration</a></li>
    <?php } ?>
    <li><a href="feedbackfront.php">Contact Us</a></li>
  </ul>
</nav>


  <!-- Promotion Form -->
  <main>
    <fieldset>
      <legend>Promotion Form</legend>
      <form action="pramotion.php" method="post">
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" name="name" required>
        </div>
        <div class="form-group">
          <label for="eno">Enrollment No./ Id</label>
          <input type="text" name="eno" required>
        </div>
        <div class="form-group">
          <label for="programme">Programme</label>
          <input type="text" name="programme" required>
        </div>
        <div class="form-group">
          <label for="pstatus">Promotion Status</label>
          <input type="text" name="pstatus" required>
        </div>
        <div style="text-align:center;">
          <button type="submit">Submit</button>
        </div>
      </form>
    </fieldset>
  </main>

  

</body>
</html>

<?php include('footer.php'); ?>