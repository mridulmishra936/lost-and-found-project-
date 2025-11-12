<?php
include '../config.php';
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// approve / delete actions
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);

    // Fetch item and user details before approving
    $query = $conn->prepare("SELECT items.name AS item_name, items.type, users.email, users.name AS user_name 
                             FROM items 
                             JOIN users ON items.user_id = users.id 
                             WHERE items.id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

        // Update the status to 'approved'
        $conn->query("UPDATE items SET status='approved' WHERE id=$id");

        // Send email notification
        $to = $data['email'];
        $subject = "Your Item Post Has Been Approved!";
        $message = "
        Hello " . htmlspecialchars($data['user_name']) . ",

        Your '" . htmlspecialchars($data['item_name']) . "' (" . htmlspecialchars($data['type']) . ") post has been approved by the admin.

        It is now visible on the Campus Lost & Found website.

        Thank you for using our service!
        ";

        $headers = "From: campuslostfound@yourcollege.com\r\n";
        $headers .= "Reply-To: no-reply@yourcollege.com\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        // Send mail
        if (mail($to, $subject, $message, $headers)) {
            echo "<script>alert('Item approved and email sent to user.');</script>";
        } else {
            echo "<script>alert('Item approved, but email failed to send.');</script>";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM items WHERE id=$id");
}

$res = $conn->query("SELECT items.*, users.name as owner FROM items JOIN users ON items.user_id=users.id ORDER BY created_at DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Panel</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
  <div class="container">
    <h2>Admin Panel</h2>
    <p>Welcome, <?=htmlspecialchars($_SESSION['admin_user'])?> | <a href="../index.php">Home</a></p>
    <table>
      <tr><th>ID</th><th>Name</th><th>Type</th><th>Owner</th><th>Status</th><th>Actions</th></tr>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?=$row['id']?></td>
          <td><?=htmlspecialchars($row['name'])?></td>
          <td><?=htmlspecialchars($row['type'])?></td>
          <td><?=htmlspecialchars($row['owner'])?></td>
          <td><?=htmlspecialchars($row['status'])?></td>
          <td>
            <?php if($row['status']!='approved'): ?>
              <a href="?approve=<?=$row['id']?>">Approve</a> |
            <?php endif; ?>
            <a href="?delete=<?=$row['id']?>" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body></html>
