<?php include 'config.php'; 
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){ header("location: login.php"); exit(); }

// Handle Status Update
if(isset($_POST['update_status'])){
    $oid = $_POST['order_id'];
    $stat = $_POST['new_status'];
    mysqli_query($conn, "UPDATE orders SET status='$stat' WHERE id='$oid'");
}

$res = mysqli_query($conn, "SELECT orders.*, users.name FROM orders JOIN users ON orders.user_id = users.id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Manage Orders</title></head>
<body style="padding:20px;">
    <h2>📦 Customer Orders</h2>
    <table>
        <tr style="background:#2d3436; color:white;">
            <th>ID</th><th>Customer</th><th>Amount</th><th>Status</th><th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td>#<?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td>$<?= $row['total_amount'] ?></td>
            <td><strong><?= $row['status'] ?></strong></td>
            <td>
                <form method="POST" style="display:flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                    <select name="new_status" style="width:120px; margin:0;">
                        <option value="Pending">Pending</option>
                        <option value="Shipped">Shipped</option>
                        <option value="Delivered">Delivered</option>
                    </select>
                    <button type="submit" name="update_status" class="btn" style="padding:5px 10px;">Fix</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>