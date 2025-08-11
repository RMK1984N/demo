<?php
require 'config.php';
require 'helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Only proceed if a valid numeric ID was provided
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM payments WHERE id = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        // Success: redirect back to listing with success message
        header("Location: display.php?success=3");
        exit;
    } else {
        $err = urlencode("Delete failed: " . $stmt->error);
        $stmt->close();
        $conn->close();
        header("Location: display.php?error={$err}");
        exit;
    }
} else {
    // No or invalid ID: redirect with error
    $conn->close();
    header("Location: display.php?error=" . urlencode("Invalid payment ID."));
    exit;
}
?>
