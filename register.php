<?php 
include 'config.php'; 
if(isset($_POST['reg'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$pass', 'user')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Account Created!'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html><head><link rel="stylesheet" href="style.css"><title>Register</title></head><body>
<div style="max-width: 400px; margin: 80px auto; background:white; padding:40px; border-radius:10px;">
    <h2>Join MOUCK</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="pass" placeholder="Password" required>
        <button type="submit" name="reg" class="btn" style="width:100%;">Sign Up</button>
    </form>
</div></body></html>