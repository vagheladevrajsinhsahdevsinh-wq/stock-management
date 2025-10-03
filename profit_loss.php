<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php"); // fixed relative path
    exit();
}
include "db.php";

// Use COALESCE to avoid NULL, cast to float for safe math/formatting
$salesRow = $conn->query("SELECT COALESCE(SUM(total_price), 0) AS total FROM transactions WHERE type = 'sale'")
    ->fetch_assoc();
$sales = isset($salesRow['total']) ? (float)$salesRow['total'] : 0.0;

$purchasesRow = $conn->query("SELECT COALESCE(SUM(total_price), 0) AS total FROM transactions WHERE type = 'purchase'")
    ->fetch_assoc();
$purchases = isset($purchasesRow['total']) ? (float)$purchasesRow['total'] : 0.0;

$profit = $sales - $purchases;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profit \& Loss</title>
    <meta charset="utf-8">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:linear-gradient(to right, #e3f2fd, #ffffff); min-height:100vh; display:flex; justify-content:center; align-items:center;">

<div style="background:white; padding:40px 35px; border-radius:16px; box-shadow:0 12px 25px rgba(0,0,0,0.1); width:100%; max-width:500px;">

     <h2 style="text-align:center; color:#333; margin-bottom:25px;">
         Profit \& Loss Report
    </h2>

    <div style="font-size:16px; line-height:1.8; color:#333;">
        <p><strong>Total Sales:</strong> ₹<?= number_format($sales, 2) ?></p>
        <p><strong>Total Purchase:</strong> ₹<?= number_format($purchases, 2) ?></p>
        <p>
            <strong style="color:<?= $profit >= 0 ? 'green' : 'red' ?>;">
                Net <?= $profit >= 0 ? 'Profit' : 'Loss' ?>:
            </strong>
            ₹<?= number_format($profit, 2) ?>
        </p>
    </div>

    <div style="text-align:center; margin-top:25px;">
        <a href="dashboard.php"
           style="text-decoration:none; padding:10px 25px; border-radius:10px; background:#6c63ff; color:white; font-weight:600; display:inline-block;">
            ← Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
