<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pw = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows==1) {
        $stmt->bind_result($id,$name,$hash);
        $stmt->fetch();
        if (password_verify($pw,$hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header("Location: index.php"); exit;
        } else { $err = "Wrong credentials."; }
    } else { $err = "No user found."; }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="assets/style.css"></head>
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
    <a href="signup.php">Sign Up</a> |
   </div>

</header>
<div class="typing-banner">
  <div class="typing-inner">
    <span id="typingText"></span>
  </div>
</div>

  <div class="container">
    <h2>Login</h2>
    <?php if(!empty($err)) echo "<p class='error'>$err</p>"; ?>
    <form method="post">
      <input name="email" type="email" placeholder="Email" required><br>
      <input name="password" type="password" placeholder="Password" required><br>
      <button type="submit">Login</button>
    </form>
    <p>No account? <a href="signup.php">Sign up</a></p>
  </div>
<footer>
  <p>© KITians | 2025-2026 <span class="heart">❤️</span></p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>

