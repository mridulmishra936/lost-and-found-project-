<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $type = $_POST['type']; // lost or found
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $location = $_POST['location'];
    $contact = $_POST['contact'];
    $date = $_POST['date'];

    // handle image upload (optional)
    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'uploads/';
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newName = uniqid('img_').'.'.$ext;
        $target = $uploadDir . $newName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imagePath = $target;
        }
    }

    $stmt = $conn->prepare("INSERT INTO items (user_id,type,name,description,location,contact,image,date) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isssssss", $user_id, $type, $name, $desc, $location, $contact, $imagePath, $date);

    if ($stmt->execute()) { header("Location: index.php"); exit; }
    else { $err = "Error: " . $conn->error; }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Item</title><link rel="stylesheet" href="assets/style.css"></head>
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
    <a href="add_item.php">Post Item</a> |
    <a href="my_items.php">My Items</a> |
    <a href="logout.php">Logout</a> |
  </div>

</header>
<div class="container">

    <h2>Add Lost / Found Item</h2>
    <?php if(!empty($err)) echo "<p class='error'>$err</p>"; ?>
    <form method="post" enctype="multipart/form-data">
      <label>Type</label>
      <select name="type">
        <option value="lost">Lost</option>
        <option value="found">Found</option>
      </select><br>

      <input name="name" placeholder="Item name" required><br>
      <textarea name="description" placeholder="Description"></textarea><br>
      <input name="location" placeholder="Location"><br>
      <input name="contact" placeholder="Your contact (phone/email)" required><br>
      <label>Date</label><input name="date" type="date"><br>

      <label>Image (optional)</label><input type="file" name="image" accept="image/*"><br>
      <button type="submit">Post Item</button>
    </form>
    <p><a href="index.php">Back to home</a></p>
  </div>
  <footer>
  <p>© KITians | 2025-2026 <span class="heart">❤️</span></p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
