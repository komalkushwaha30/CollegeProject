<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Result Page</title>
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
    /* Container */
    main {
      flex: 1;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }
    fieldset {
      max-width: 850px;
      width: 100%;
      background: white;
      padding: 25px;
      border: 2px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    legend {
      font-size: 22px;
      font-weight: bold;
      color: #0a192f;
      padding: 0 8px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      border-radius: 8px;
      overflow: hidden;
    }
    th, td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }
    th {
      background: #0a192f;
      color: #fff;
    }
    tr:nth-child(even) {
      background: #f8fafc;
    }
    tr:hover {
      background: #facc15;
      color: #0a192f;
      font-weight: 500;
    }
    select {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 100%;
    }

    /* Footer */
    footer {
      background: #0a192f;
      color: #f1f5f9;
      text-align: center;
      padding: 15px;
      font-size: 0.85rem;
      margin-top: auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav ul { flex-direction: column; }
      table, th, td { font-size: 14px; }
      select { font-size: 14px; }
    }
  </style>
</head>
<body>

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
      <li><a href="pramotionfront.php">Promotions</a></li>
      <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == 'Yes') { ?>
        <li><a href="adminpage.php">Administration</a></li>
        <li><a href="hrmanagement.php">HR Management</a></li>
        <li><a href="emanagement.php">Employee Management</a></li>
        <li><a href="logout.php">Logout</a></li>
      <?php } else { ?>
        <li><a href="loginfront.php">Login</a></li>
        <li><a href="registrationfront.php">Registration</a></li>
      <?php } ?>
      <li><a href="feedbackfront.php">Contact Us</a></li>
    </ul>
  </nav>

  <!-- Main Content -->
  <main>
    <fieldset>
      <legend>Result</legend>
      <table>
        <tr>
          <th>For Post</th>
          <td colspan="2">
            <select name="designation">
              <option value="">-- Select --</option>
              <option value="Trainee">Trainee</option>
              <option value="S/w Developer">S/w Developer</option>
              <option value="S/w Programmer">S/w Programmer</option>
              <option value="Data Analyst">Data Analyst</option>
              <option value="IT Department">IT Department</option>
              <option value="HR Department">HR Department</option>
              <option value="Manager">Manager</option>
              <option value="Receptionist">Receptionist</option>
            </select>
          </td>
        </tr>
        <tr>
          <th>Enrollment No./ Id</th>
          <th>Name</th>
          <th>Status</th>
        </tr>
        <tr><td>12354</td><td>Naveen</td><td>Pass</td></tr>
        <tr><td>54321</td><td>Amit</td><td>Pass</td></tr>
        <tr><td>1235</td><td>Sumit</td><td>Pass</td></tr>
        <tr><td>12587</td><td>Kiran</td><td>Pass</td></tr>
        <tr><td>45313</td><td>Jackson</td><td>Pass</td></tr>
      </table>
    </fieldset>
  </main>

  

</body>
</html>
<?php include('footer.php'); ?>
