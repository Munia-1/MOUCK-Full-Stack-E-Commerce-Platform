<?php include 'config.php'; 
if(!isset($_SESSION['user'])){ header("location: login.php"); exit(); }
$uid = $_SESSION['user']['id'];

if(isset($_POST['send'])){
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);
    mysqli_query($conn, "INSERT INTO messages (user_id, sender, message) VALUES ('$uid', 'user', '$msg')");
}
?>
<!DOCTYPE html>
<html><head><link rel="stylesheet" href="style.css"><title>Chat Support</title></head>
<body style="padding:20px;">
    <h2>💬 Chat with MOUCK Support</h2>
    <div style="height:300px; overflow-y:scroll; border:1px solid #ddd; padding:15px; background:white; margin-bottom:10px;">
        <?php
        $chat = mysqli_query($conn, "SELECT * FROM messages WHERE user_id='$uid' ORDER BY created_at ASC");
        while($c = mysqli_fetch_assoc($chat)){
            $color = ($c['sender'] == 'admin') ? "#dfe6e9" : "#ffeaa7";
            $align = ($c['sender'] == 'admin') ? "left" : "right";
            echo "<div style='text-align:$align;'><p style='background:$color; display:inline-block; padding:10px; border-radius:10px;'>".$c['message']."</p></div>";
        }
        ?>
    </div>
    <form method="POST">
        <input type="text" name="msg" placeholder="Type a message..." required>
        <button type="submit" name="send" class="btn">Send</button>
    </form>
</body>
</html>