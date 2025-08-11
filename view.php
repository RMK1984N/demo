<?php
require 'config.php';
require 'helpers.php'; // if you use e() escaping function

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM payments WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    die("Payment not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Payment</title>
    <link rel="stylesheet" href="display.css">
</head>
<body>
<div class="display-container">
    <h1>View Payment</h1>
    <p><strong>Name:</strong> <?= e($payment['name']) ?></p>
    <p><strong>Number:</strong> <?= e($payment['number']) ?></p>
    <p><strong>Destination:</strong> <?= e($payment['destination']) ?></p>
    <p><strong>Amount:</strong> <?= number_format((float)$payment['amount'], 2) ?></p>
    <p><strong>Date:</strong> <?= e($payment['created_at']) ?></p>
    <div class="links">
        <a href="display.php">Back to List</a>
    </div>
</div>
</body>
</html>
