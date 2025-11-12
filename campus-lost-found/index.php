<?php
include 'config.php';
$search = isset($_GET['q']) ? $_GET['q'] : '';

if ($search) {
  $q = "%".$search."%";
  $stmt = $conn->prepare("SELECT items.*, users.name as owner FROM items JOIN users ON items.user_id=users.id WHERE status='approved' AND (items.name LIKE ? OR items.description LIKE ? OR items.location LIKE ?) ORDER BY created_at DESC");
  $stmt->bind_param("sss",$q,$q,$q);
} else {
  $stmt = $conn->prepare("SELECT items.*, users.name as owner FROM items JOIN users ON items.user_id=users.id WHERE status='approved' AND type='lost' ORDER BY created_at DESC");

}
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Campus Lost & Found</title><link rel="stylesheet" href="assets/style.css"></head>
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
      <?php if(isset($_SESSION['user_id'])): ?>
       Hello, <?=htmlspecialchars($_SESSION['user_name'])?> |
        <a href="add_item.php">Post Item</a> |
        <a href="my_items.php">My Items</a> |
        <a href="logout.php">Logout</a>
       

      <?php else: ?>
        <a href="login.php">Login</a> | <a href="signup.php">Sign up</a>
      <?php endif; ?>
      | <a href="admin/login.php">Admin</a>
    </div>
  </header>
  <?php if (!isset($_SESSION['user_id'])): ?>
  <div class="typing-banner">
  <div class="typing-inner">
    <span id="typingText"></span>
  </div>
</div>
<?php endif; ?>

 <div class="container">
    <form method="get" class="search">
      <input name="q" placeholder="Search items..." value="<?=htmlspecialchars($search)?>">
      <button type="submit">Search</button>
    </form>

    <div class="items">
      <?php while($row = $res->fetch_assoc()): ?>
        <div class="card">
          <h3><?=htmlspecialchars($row['name'])?> <small>(<?=htmlspecialchars($row['type'])?>)</small></h3>
          <?php if($row['image']): ?>
            <img src="<?=htmlspecialchars($row['image'])?>" style="max-width:200px"><br>
          <?php endif; ?>
          <p><?=nl2br(htmlspecialchars($row['description']))?></p>
          <p><b>Location:</b> <?=htmlspecialchars($row['location'])?> | <b>Date:</b> <?=htmlspecialchars($row['date'])?></p>
          <p><b>Posted by:</b> <?=htmlspecialchars($row['owner'])?></p>
          <p><b>Contact:</b> <?=htmlspecialchars($row['contact'])?></p>

        </div>
      <?php endwhile; ?>
    </div>
  </div>
 <footer>
  <p>© KITians | 2025-2026 <span class="heart">❤️</span></p>
</footer>

<script src="assets/script.js"></script>
</body>
</html>
