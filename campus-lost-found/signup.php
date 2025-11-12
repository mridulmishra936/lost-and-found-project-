<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pw = $_POST['password'];

    // simple validation
    if (!$name || !$email || !$pw) { $err = "All fields required."; }
    else {
      $hash = password_hash($pw, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
      $stmt->bind_param("s", $email); $stmt->execute(); $stmt->store_result();
      if ($stmt->num_rows > 0) { $err = "Email already registered."; }
      else {
        $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $email, $hash);
        if ($stmt->execute()) { header("Location: login.php"); exit; }
        else { $err = "DB error: " . $conn->error; }
      }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Sign Up</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
    <header>
    <div class="logo-section">
    <img src="assets/college-logo.jpg" alt="College Logo" class="college-logo">
    <div class="college-title">
      <h1 align="center">K.I.T CAMPUS COMPASS</h1>
      <p>Campus Lost & Found Portal</p>
    </div>
  </div>
  

  <div class="toplinks">
    <a href="index.php">Home</a> |
    <a href="login.php">Login</a> |
    
  </div>

</header>
<div class="typing-banner">
  <div class="typing-inner">
    <span id="typingText"></span>
  </div>
</div>

  <div class="container">
    <h2>Create account</h2>
    <?php if(!empty($err)) echo "<p class='error'>$err</p>"; ?>
    <form method="post">
      <input name="name" placeholder="Full name" required><br>
      <input name="email" type="email" placeholder="Email" required><br>
      <input name="password" type="password" placeholder="Password" required><br>
      <button type="submit">Sign Up</button>
    </form>
    <p>Have an account? <a href="login.php">Login</a></p>
  </div>
<footer>
  <p>© KITians | 2025-2026 <span class="heart">❤️</span></p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>

