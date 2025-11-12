<?php
include '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pw = $_POST['password'];
    $stmt = $conn->prepare("SELECT id,password FROM admin WHERE username=?");
    $stmt->bind_param("s",$user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows==1) {
        $stmt->bind_result($id,$hash); $stmt->fetch();
        if (password_verify($pw,$hash)) {
            $_SESSION['admin_id']=$id; $_SESSION['admin_user']=$user;
            header("Location: index.php"); exit;
        } else $err="Wrong credentials";
    } else $err="No admin user";
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
  <div class="container">
    <h2>Admin Login</h2>
    <?php if(!empty($err)) echo "<p class='error'>$err</p>"; ?>
    <form method="post">
      <input name="username" placeholder="username"><br>
      <input name="password" type="password" placeholder="password"><br>
      <button type="submit">Login</button>
    </form>
  </div>
</body></html>
