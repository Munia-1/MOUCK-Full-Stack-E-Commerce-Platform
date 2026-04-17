<?php 
include 'config.php'; 

if(!isset($_SESSION['user'])){
    header("location: login.php");
    exit();
}

$uid = $_SESSION['user']['id'];

// Handle Profile Info Update
if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $sql = "UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id='$uid'";
    if(mysqli_query($conn, $sql)){
        $_SESSION['user']['name'] = $name;
        echo "<script>alert('Profile Updated!'); window.location='profile.php';</script>";
    }
}

// Handle Password Change Update
if(isset($_POST['change_pass'])){
    $old = $_POST['old_pass'];
    $new = $_POST['new_pass'];
    
    $res = mysqli_query($conn, "SELECT password FROM users WHERE id='$uid'");
    $u_data = mysqli_fetch_assoc($res);
    
    // Verifies against the hashed password in your DB
    if(password_verify($old, $u_data['password'])){
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id='$uid'");
        echo "<script>alert('Password Changed Successfully!');</script>";
    } else {
        echo "<script>alert('Current password incorrect!');</script>";
    }
}

$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id='$uid'");
$u = mysqli_fetch_assoc($user_res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account - MOUCK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #f4f7f6;">

<nav>
    <h1>MOUCK</h1>
    <div>
        <a href="index.php">Shop</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="container" style="display: flex; gap: 30px; margin-top: 30px; align-items: flex-start;">
    
    <div style="width: 250px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h3 style="margin-top:0; color:#2d3436;">Menu</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="padding: 12px 0; border-bottom: 1px solid #eee;"><a href="profile.php" style="text-decoration:none; color:#e67e22; font-weight:bold;">👤 My Profile</a></li>
            <li style="padding: 12px 0; border-bottom: 1px solid #eee;"><a href="wishlist.php" style="text-decoration:none; color:#636e72;">❤ My Wishlist</a></li>
            <li style="padding: 12px 0; border-bottom: 1px solid #eee;"><a href="orders.php" style="text-decoration:none; color:#636e72;">📦 My Orders</a></li>
            <li style="padding: 12px 0;"><a href="logout.php" style="text-decoration:none; color:#d63031;">➡ Logout</a></li>
        </ul>
    </div>

    <div style="flex: 1; display: flex; flex-direction: column; gap: 25px;">
        
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h2 style="margin-top: 0;">Profile Management</h2>
            <form method="POST">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($u['name'] ?? '') ?>" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; margin-bottom:15px;">

                <label style="display:block; margin-bottom:5px; font-weight:bold;">Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>" placeholder="016XXXXXXXX" pattern="01[3-9][0-9]{8}" maxlength="11" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; margin-bottom:15px;">

                <label style="display:block; margin-bottom:5px; font-weight:bold;">Address</label>
                <input type="text" name="address" value="<?= htmlspecialchars($u['address'] ?? '') ?>" placeholder="Dhaka, Bangladesh" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; margin-bottom:20px;">

                <button type="submit" name="update_profile" class="btn">Update Information</button>
            </form>
        </div>

        <div id="security" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0;">Change Password</h3>
            <form method="POST">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Current Password</label>
                <input type="password" name="old_pass" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; margin-bottom:15px;">

                <label style="display:block; margin-bottom:5px; font-weight:bold;">New Password</label>
                <input type="password" name="new_pass" required style="width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; margin-bottom:20px;">

                <button type="submit" name="change_pass" class="btn" style="background: #2d3436;">Update Password</button>
            </form>
        </div>
        
    </div>
</div>

</body>
</html>