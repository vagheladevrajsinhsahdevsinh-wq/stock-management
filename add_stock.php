<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $purchase_price = $_POST['purchase_price'];
    $sale_price = $_POST['sale_price'];
    $status = $_POST['status'];

    $sql = "INSERT INTO stock_items (item_name, category, quantity, purchase_price, sale_price, status)
            VALUES ('$item_name', '$category', '$quantity', 'purchase_price', '$sale_price', '$status')";

    $msg = $conn->query($sql)
        ? " Stock item added successfully!"
        : " Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:linear-gradient(135deg, #8e9eab, #eef2f3); min-height:100vh; display:flex; justify-content:center; align-items:center;">

<div style="background:white; padding:40px 35px; border-radius:20px; box-shadow:0 12px 30px rgba(0,0,0,0.15); width:100%; max-width:480px;">

    <h2 style="text-align:center; color:#333; margin-bottom:25px;">
        <span style="color:#6c63ff; font-size:22px; vertical-align:middle;"></span>
        <span style="vertical-align:middle;">Add New Stock Item</span>
    </h2>

    <form method="post">
        <input type="text" name="item_name" placeholder="Item Name" required
               style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:12px; font-size:15px;">
        <input type="text" name="category" placeholder="Category" required
               style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:12px; font-size:15px;">
        <input type="number" name="quantity" placeholder="Quantity" required
               style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:12px; font-size:15px;">
        <input type="number" step="0.01" name="purchase_price" placeholder="Purchase Price ₹" required
               style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:12px; font-size:15px;">
        <input type="number" step="0.01" name="sale_price" placeholder="Sale Price ₹" required
               style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:12px; font-size:15px;">

        <select name="status" required
                style="width:100%; padding:12px; margin-bottom:20px; border:1px solid #ccc; border-radius:12px; font-size:15px;">
            <option value="Available">Available</option>
            <option value="Out of Stock">Out of Stock</option>
        </select>

        <button type="submit"
                style="width:100%; background:#4e54c8; color:white; border:none; padding:12px; border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:0.3s;">Add Item
        </button>
    </form>

    <?php if (isset($msg)) echo "<p style='margin-top:15px; color:green; text-align:center;'>$msg</p>"; ?>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php"
           style="text-decoration:none; padding:10px 20px; border-radius:10px; background:#6c63ff; color:white; font-weight:600; display:inline-block;">
                     Back to Dashboard
        </a>
    </div>

</div>
</body>
</html>
