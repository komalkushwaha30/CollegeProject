<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Management System - Exam</title>
  <style>
    /* Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: "Segoe UI", Arial, sans-serif;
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
    /* Main */
    main {
      flex: 1;
      padding: 20px;
      max-width: 900px;
      margin: auto;
    }
    fieldset {
      border: 2px solid #ddd;
      padding: 20px;
      border-radius: 10px;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    legend {
      font-weight: bold;
      font-size: 1.3rem;
      color: #0a192f;
      padding: 0 10px;
    }
    h4 {
      margin: 10px 0 20px;
      font-weight: normal;
      color: #334155;
    }
    .question {
      margin: 20px 0;
      padding: 15px;
      border-left: 4px solid #facc15; /* yellow highlight */
      background: #f8fafc;
      border-radius: 6px;
    }
    .question p {
      font-weight: bold;
      margin-bottom: 10px;
    }
    .options {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
    }
    .options label {
      background: #e2e8f0;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
      flex: 1 1 calc(50% - 15px);
    }
    .options label:hover {
      background: #cbd5e1;
      transform: translateY(-2px);
    }
    input[type="radio"] {
      margin-right: 8px;
    }

    /* Submit Button */
    .submit-btn {
      margin-top: 20px;
      padding: 12px 20px;
      background: #0a192f;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s;
    }
    .submit-btn:hover {
      background: #facc15;
      color: #0a192f;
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
      .options label {
        flex: 1 1 100%;
      }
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
      <li><a href="exam.php" style="color:#facc15;">Exam</a></li>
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
      <legend>Question Paper Part - I</legend>
      <form action="pramotion.php" method="post">
        <h4>Please select only one option. All the questions are mandatory.</h4>

        <div class="question">
          <p>Q1. Who is the present Prime Minister of India?</p>
          <div class="options">
            <label><input type="radio" name="r1" value="Sushma Swaraj"> Sushma Swaraj</label>
            <label><input type="radio" name="r1" value="Rajnath Singh"> Rajnath Singh</label>
            <label><input type="radio" name="r1" value="Mukesh Ambani"> Mukesh Ambani</label>
            <label><input type="radio" name="r1" value="Narendra Modi"> Narendra Modi</label>
          </div>
        </div>

        <div class="question">
          <p>Q2. Who is the present President of America?</p>
          <div class="options">
            <label><input type="radio" name="r2" value="Hillary Clinton"> Hillary Clinton</label>
            <label><input type="radio" name="r2" value="George Bush"> George Bush</label>
            <label><input type="radio" name="r2" value="Mark Chalsan"> Mark Chalsan</label>
            <label><input type="radio" name="r2" value="Donald Trump"> Donald Trump</label>
          </div>
        </div>

        <div class="question">
          <p>Q3. Which is the Economic Capital of India?</p>
          <div class="options">
            <label><input type="radio" name="r3" value="Delhi"> Delhi</label>
            <label><input type="radio" name="r3" value="Gujarat"> Gujarat</label>
            <label><input type="radio" name="r3" value="Mumbai"> Mumbai</label>
            <label><input type="radio" name="r3" value="Kolkata"> Kolkata</label>
          </div>
        </div>

        <div class="question">
          <p>Q4. Who is the Mahatma Gandhi of Africa?</p>
          <div class="options">
            <label><input type="radio" name="r4" value="G L Nehru"> G L Nehru</label>
            <label><input type="radio" name="r4" value="Nelson Mandela"> Nelson Mandela</label>
            <label><input type="radio" name="r4" value="Kang Johnson"> Kang Johnson</label>
            <label><input type="radio" name="r4" value="Evin Colin"> Evin Colin</label>
          </div>
        </div>

        <div class="question">
          <p>Q5. Who is Lionel Messi?</p>
          <div class="options">
            <label><input type="radio" name="r5" value="Cricketer"> Cricketer</label>
            <label><input type="radio" name="r5" value="Footballer"> Footballer</label>
            <label><input type="radio" name="r5" value="Economist"> Economist</label>
            <label><input type="radio" name="r5" value="Scientist"> Scientist</label>
          </div>
        </div>

        <button type="submit" class="submit-btn">Submit</button>
      </form>
    </fieldset>
  </main>


</body>
</html>
<?php include('footer.php'); ?>
