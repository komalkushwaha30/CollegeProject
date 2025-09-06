<?php include('header.php'); ?>
<style>
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: "Segoe UI", sans-serif; background:#fff; }

/* Page Container */
#contain {
  display:flex;
  justify-content:center;
  align-items:center;
  padding:50px 15px;
  min-height:80vh;
}

/* Feedback Card */
#feedback {
  background:#fff;
  width:100%;
  max-width:600px;
  padding:30px;
  border-radius:12px;
  box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

/* Title */
#feedback legend {
  font-size:1.3rem;
  font-weight:600;
  padding:12px 15px;
  border-radius:8px;
  margin-bottom:20px;
  color:#fff;
  background:#0a192f;
  text-align:center;
}

/* Labels */
#feedback label {
  font-weight:600;
  margin-bottom:6px;
  display:block;
  color:#0a192f;
}

/* Inputs & Textarea */
#feedback input, 
#feedback textarea {
  width:100%;
  padding:12px;
  border:1px solid #ccc;
  border-radius:8px;
  font-size:1rem;
  margin-bottom:15px;
  outline:none;
  transition:border .3s;
}
#feedback input:focus, 
#feedback textarea:focus {
  border-color:#facc15;
}

/* Button */
#feedback button {
  background:#0a192f;
  color:#fff;
  border:none;
  padding:12px 20px;
  border-radius:8px;
  font-size:1rem;
  cursor:pointer;
  transition:background .3s, color .3s;
}
#feedback button:hover {
  background:#facc15;
  color:#0a192f;
}
</style>

<div id="contain">
  <form action="feedback.php" method="post" id="feedback">
    <fieldset>
      <legend>Feedback / Suggestion</legend>

      <label for="name">Your Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your name" required>

      <label for="emailid">Email-Id</label>
      <input type="email" name="emailid" id="emailid" placeholder="Enter your email" required>

      <label for="comment">Comment</label>
      <textarea name="comment" id="comment" rows="5" placeholder="Write your feedback here..." required></textarea>

      <div style="text-align:center;">
        <button type="submit">Submit</button>
      </div>
    </fieldset>
  </form>
</div>

<?php include('footer.php'); ?>
