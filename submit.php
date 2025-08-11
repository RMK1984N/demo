<?php
// submit.php - handle form submission (server-side validation + prepared statement)
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$number = trim($_POST['number'] ?? '');
$destination = trim($_POST['destination'] ?? '');
$amount = trim($_POST['amount'] ?? '');

$errors = [];

// Basic validation
if ($name === '') {
    $errors[] = 'Name is required';
}
if ($number === '' || !preg_match('/^\d{6,15}$/', $number)) {
    $errors[] = 'Number is required and should be 6-15 digits';
}
if ($destination === '') {
    $errors[] = 'Destination is required';
}
if ($amount === '' || !is_numeric($amount) || floatval($amount) <= 0) {
    $errors[] = 'Amount must be a positive number';
}

if ($errors) {
    $err = urlencode(implode(' | ', $errors));
    header("Location: index.php?error={$err}");
    exit;
}

// Insert safely using prepared statement
$stmt = $conn->prepare("INSERT INTO payments (name, number, destination, amount, created_at) VALUES (?, ?, ?, ?, NOW())");
if (!$stmt) {
    $err = urlencode('Prepare failed: ' . $conn->error);
    header("Location: index.php?error={$err}");
    exit;
}
$amount_float = (float)$amount;
$stmt->bind_param('sssd', $name, $number, $destination, $amount_float);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: display.php?success=1");
    exit;
} else {
    $err = urlencode('Database error: ' . $stmt->error);
    $stmt->close();
    $conn->close();
    header("Location: index.php?error={$err}");
    exit;
}
