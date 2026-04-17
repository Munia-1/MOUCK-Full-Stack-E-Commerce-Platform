<?php include 'config.php'; 
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){ header("location: login.php"); exit(); }

if(isset($_POST['reply'])){
    $uid = $_POST['user_id'];
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);
    mysqli_query($conn, "INSERT INTO messages (user_id, sender, message) VALUES ('$uid', 'admin', '$msg')");
}
?>
<!DOCTYPE html>
<html><head><link rel="stylesheet" href="style.css"><title>Support Tickets</title></head>
<body style="padding:20px;">
    <h2>🎧 Customer Inquiries</h2>
    <?php
    $users = mysqli_query($conn, "SELECT DISTINCT user_id, users.name FROM messages JOIN users ON messages.user_id = users.id");
    while($u = mysqli_fetch_assoc($users)): ?>
        <div style="background:white; padding:15px; margin-bottom:10px; border-radius:8px; border-left: 5px solid #e67e22;">
            <h4>Chat with <?= $u['name'] ?></h4>
            <form method="POST">
                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                <input type="text" name="msg" placeholder="Type reply..." required>
                <button type="submit" name="reply" class="btn">Reply</button>
            </form>
        </div>
    <?php endwhile; ?>
</body>
</html>