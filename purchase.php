<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_id = $_POST['item_id'];
    $qty = $_POST['quantity'];
    $price = $_POST['total_price'];
    $date = date('Y-m-d');

    $conn->query("INSERT INTO transactions (item_id, type, quantity, total_price, transaction_date)
                  VALUES ($item_id, 'purchase', $qty, $price, '$date')");

    // Update stock quantity
    $conn->query("UPDATE stock_items SET quantity = quantity + $qty WHERE id=$item_id");

    $msg = "✅ Purchase recorded successfully.";
}

$items = $conn->query("SELECT * FROM stock_items");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Purchase</title>
        <link rel="stylesheet" href="style.css">

</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:linear-gradient(135deg, #dfe9f3, #ffffff); min-height:100vh; display:flex; justify-content:center; align-items:center;">

<div style="background:white; padding:40px 35px; border-radius:16px; box-shadow:0 12px 30px rgba(0,0,0,0.1); width:100%; max-width:480px;">
    <h2 style="text-align:center; color:#333; margin-bottom:25px;">
        <span style="color:#4e54c8; font-size:22px;">🛒</span>
        <span style="vertical-align:middle;">Add Purchase Entry</span>
    </h2>

    <form method="post">
        <select name="item_id" required
                style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:10px; font-size:15px;">
            <option value="">Select Item</option>
            <?php while($item = $items->fetch_assoc()) { ?>
                <option value="<?= $item['id'] ?>"><?= $item['item_name'] ?></option>
            <?php } ?>
        </select>

        <input type="number" name="quantity" placeholder="Quantity" required
               style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ccc; border-radius:10px; font-size:15px;">

        <input type="number" step="0.01" name="total_price" placeholder="Total Price ₹" required
               style="width:100%; padding:12px; margin-bottom:20px; border:1px solid #ccc; border-radius:10px; font-size:15px;">

        <button type="submit"
                style="width:100%; background:#4e54c8; color:white; border:none; padding:12px; border-radius:10px; font-size:16px; font-weight:600; cursor:pointer;">
            ➕ Record Purchase
        </button>
    </form>

    <?php if (isset($msg)) echo "<p style='margin-top:15px; color:green; text-align:center;'>$msg</p>"; ?>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php"
           style="text-decoration:none; padding:10px 20px; border-radius:10px; background:#6c63ff; color:white; font-weight:600; display:inline-block;">
            ← Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>
