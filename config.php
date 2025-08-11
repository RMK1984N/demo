<?php
// config.php - update DB credentials below
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'payment_db';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    // In production, avoid showing raw DB errors.
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
