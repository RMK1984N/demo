<?php
// fetch.php - loads $payments array for display.php
require_once 'config.php';
$payments = [];

$sql = "SELECT id, name, number, destination, amount, created_at FROM payments ORDER BY id DESC";
if ($res = $conn->query($sql)) {
    while ($row = $res->fetch_assoc()) {
        $payments[] = $row;
    }
    $res->free();
}
$conn->close();
