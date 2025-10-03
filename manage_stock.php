<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
include "db.php";


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM stock_items WHERE id=$id");
    header("Location: manage_stock.php");
}


if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $purchase_price = $_POST['purchase_price'];
    $sale_price = $_POST['sale_price'];
    $status = $_POST['status'];

    $conn->query("UPDATE stock_items SET 
        item_name='$item_name', 
        category='$category', 
        quantity='$quantity', 
        purchase_price='$purchase_price', 
        sale_price='$sale_price', 
        status='$status' 
        WHERE id=$id");

    header("Location: manage_stock.php");
}

$result = $conn->query("SELECT * FROM stock_items");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Stock</title>
</head>
<body style="margin:0; padding:30px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:linear-gradient(to right, #eef2f3, #8e9eab);">

<h2 style="text-align:center; color:#333; margin-bottom:30px;">📦 Manage Stock Items</h2>

<table style="width:100%; border-collapse:collapse; background:white; box-shadow:0 5px 15px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden;">
    <tr style="background:#4e54c8; color:white;">
        <th style="padding:12px;">ID</th>
        <th style="padding:12px;">Name</th>
        <th style="padding:12px;">Category</th>
        <th style="padding:12px;">Qty</th>
        <th style="padding:12px;">Purchase ₹</th>
        <th style="padding:12px;">Sale ₹</th>
        <th style="padding:12px;">Status</th>
        <th style="padding:12px;">Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr style="border-bottom:1px solid #ddd;">
        <form method="post">
            <td style="padding:10px; text-align:center;"><?= $row['id'] ?></td>
            <td style="padding:10px;"><input name="item_name" value="<?= $row['item_name'] ?>" style="width:100%; padding:6px; border-radius:6px; border:1px solid #ccc;"></td>
            <td style="padding:10px;"><input name="category" value="<?= $row['category'] ?>" style="width:100%; padding:6px; border-radius:6px; border:1px solid #ccc;"></td>
            <td style="padding:10px;"><input name="quantity" type="number" value="<?= $row['quantity'] ?>" style="width:100%; padding:6px; border-radius:6px; border:1px solid #ccc;"></td>
            <td style="padding:10px;"><input name="purchase_price" type="number" value="<?= $row['purchase_price'] ?>" style="width:100%; padding:6px; border-radius:6px; border:1px solid #ccc;"></td>
            <td style="padding:10px;"><input name="sale_price" type="number" value="<?= $row['sale_price'] ?>" style="width:100%; padding:6px; border-radius:6px; border:1px solid #ccc;"></td>
            <td style="padding:10px;">
                <select name="status" style="width:100%; padding:6px; border-radius:6px; border:1px solid #ccc;">
                    <option <?= $row['status']=='Available'?'selected':'' ?>>Available</option>
                    <option <?= $row['status']=='Out of Stock'?'selected':'' ?>>Out of Stock</option>
                </select>
            </td>
            <td style="padding:10px; text-align:center;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button name="update" style="background:#28a745; color:white; border:none; padding:6px 10px; border-radius:6px; margin-bottom:5px; cursor:pointer;">Update</button><br>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')"
                   style="background:#dc3545; color:white; padding:6px 10px; text-decoration:none; border-radius:6px; display:inline-block;">Delete</a>
            </td>
        </form>
    </tr>
    <?php } ?>
</table>

<div style="text-align:center; margin-top:30px;">
    <a href="dashboard.php" style="text-decoration:none; background:#6c63ff; color:white; padding:10px 20px; border-radius:10px; font-weight:bold; display:inline-block;">
        ← Back to Dashboard
    </a>
</div>

</body>
</html>
