<?php
// display.php - show saved payments with delete option
require_once 'fetch.php';
function e($s)
{
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$showSuccess = isset($_GET['success']);
$showDeleted = isset($_GET['deleted']);
$showError = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Payments</title>
  <link rel="stylesheet" href="display.css">
</head>

<body>
  <main class="display-container">
    <h1>Payment Records</h1>

    <?php if ($showSuccess): ?>
      <p class="notice success">Payment saved successfully.</p>
    <?php endif; ?>

    <?php if ($showDeleted): ?>
      <p class="notice success">Record deleted successfully.</p>
    <?php endif; ?>

    <?php if ($showError): ?>
      <p class="notice error"><?= e($_GET['error']) ?></p>
    <?php endif; ?>

    <?php if (empty($payments)): ?>
      <p class="empty">No payment records found.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Number</th>
              <th>Destination</th>
              <th>Amount</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($payments as $p): ?>
              <tr>
                <td><?= e($p['id']) ?></td>
                <td><?= e($p['name']) ?></td>
                <td><?= e($p['number']) ?></td>
                <td><?= e($p['destination']) ?></td>
                <td><?= number_format((float) $p['amount'], 2) ?></td>
                <td><?= e($p['created_at']) ?></td>
                <td>
                  <a class="view-btn" href="view.php?id=<?= e($p['id']) ?>">View</a>
                  <a class="edit-btn" href="edit.php?id=<?= e($p['id']) ?>">Edit</a>
                  <a class="delete-btn" href="delete.php?id=<?= e($p['id']) ?>"
                    onclick="return confirm('Delete this record?')">Delete</a>
                </td>

              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <p class="links">
      <a href="index.php">Add New Payment</a>
    </p>
  </main>
</body>

</html>