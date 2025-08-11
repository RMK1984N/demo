<?php
require 'config.php';
require 'helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$err = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $number = trim($_POST['number']);
    $destination = trim($_POST['destination']);
    $amount = (float)$_POST['amount'];

    $stmt = $conn->prepare("UPDATE payments SET name=?, number=?, destination=?, amount=? WHERE id=?");
    $stmt->bind_param('sssdi', $name, $number, $destination, $amount, $id);
    
    if ($stmt->execute()) {
        header("Location: display.php?success=2");
        exit;
    } else {
        $err = "Update failed: " . $stmt->error;
    }
    
    $stmt->close();
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM payments WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();
$stmt->close();

if (!$payment) {
    die("Payment not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h1>Edit Payment</h1>
    <?php if ($err): ?>
        <div class="notice error"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" value="<?= e($payment['name']) ?>" required>

        <label>Number</label>
        <input type="tel" name="number" value="<?= e($payment['number']) ?>" required>

        <label>Destination</label>
        <input type="text" name="destination" value="<?= e($payment['destination']) ?>" required>

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" value="<?= e($payment['amount']) ?>" required>

        <button type="submit">Update</button>
    </form>

    <div class="links">
        <a href="display.php">Back</a>
    </div>
</div>
</body>
</html>
