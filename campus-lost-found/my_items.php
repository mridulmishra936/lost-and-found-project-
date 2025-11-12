<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// Handle "mark as found" action
if (isset($_GET['found_id'])) {
  $id = intval($_GET['found_id']);
  // Make sure this item belongs to the user
  $check = $conn->prepare("SELECT id FROM items WHERE id=? AND user_id=?");
  $check->bind_param("ii", $id, $user_id);
  $check->execute();
  $check->store_result();
  if ($check->num_rows > 0) {
    $conn->query("UPDATE items SET status='found' WHERE id=$id");
  }
  header("Location: my_items.php");
  exit;
}

// Get all user items
$stmt = $conn->prepare("SELECT * FROM items WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Items - Campus Lost & Found</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
      <div class="logo-section">
    <img src="assets/college-logo.jpg" alt="College Logo" class="college-logo">
    <div class="college-title">
      <h1 align="center">K.I.T CAMPUS COMPASS</h1>
      <p>Campus Lost & Found Portal</p>
    </div>
  </div>
  <h1>My Items</h1>

 
  <div class="toplinks">
    <a href="index.php">Home</a> |
    <a href="add_item.php">Add Item</a> |
    <a href="logout.php">Logout</a>
    </div>

</header>


<div class="container">
  <h2>Items You Posted</h2>
  <?php while ($row = $res->fetch_assoc()): ?>
    <div class="card">
      <h3><?=htmlspecialchars($row['name'])?> <small>(<?=htmlspecialchars($row['type'])?>)</small></h3>
      <?php if ($row['image']): ?>
        <img src="<?=htmlspecialchars($row['image'])?>" style="max-width:200px"><br>
      <?php endif; ?>
      <p><?=nl2br(htmlspecialchars($row['description']))?></p>
      <p><b>Location:</b> <?=htmlspecialchars($row['location'])?></p>
      <p><b>Status:</b> <?=htmlspecialchars($row['status'])?></p>
      
      <?php if ($row['type'] == 'lost' && $row['status'] == 'approved'): ?>
        <a href="?found_id=<?=$row['id']?>" onclick="return confirm('Mark this item as found/returned?')">
          <button>✅ Mark as Found</button>
        </a>
      <?php elseif ($row['status'] == 'found'): ?>
        <p style="color:green;">✔ This item has been marked as found.</p>
      <?php endif; ?>
    </div>
  <?php endwhile; ?>
</div>
<footer>
  <p>© KITians | 2025-2026 <span class="heart">❤️</span></p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
