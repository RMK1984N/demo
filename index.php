<?php
// index.php - Payment form
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$msg = isset($_GET['success']) ? 'Payment recorded successfully.' : '';
$err = isset($_GET['error']) ? e($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Payment Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="form-container">
    <h1>Make a Payment</h1>

    <?php if ($msg): ?>
      <p class="notice success"><?= e($msg) ?></p>
    <?php endif; ?>

    <?php if ($err): ?>
      <p class="notice error"><?= $err ?></p>
    <?php endif; ?>

    <form action="submit.php" method="post" novalidate>
      <label for="name">Name</label>
      <input id="name" name="name" type="text" maxlength="100" required placeholder="Your name">

      <label for="number">Phone / Number</label>
      <input id="number" name="number" type="tel" inputmode="numeric" pattern="\d{6,15}" maxlength="15" required placeholder="e.g. 9876543210">

      <label for="destination">Destination</label>
      <input id="destination" name="destination" type="text" maxlength="150" required placeholder="Destination">

      <label for="amount">Amount (INR)</label>
      <input id="amount" name="amount" type="number" min="0.01" step="0.01" required placeholder="e.g. 250.00">

      <button type="submit">Pay Now</button>
    </form>

    <p class="links">
      <a href="display.php">View Payments</a>
    </p>
  </main>
</body>
</html>
