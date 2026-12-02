<?php
session_start();

// Retrieve from POST on initial load, or fallback to SESSION if page refreshes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendee_name'])) {
    $_SESSION['attendee_name']  = trim($_POST['attendee_name'] ?? '');
    $_SESSION['attendee_email'] = trim($_POST['attendee_email'] ?? '');
    $_SESSION['ticket_tier']    = trim($_POST['ticket_tier'] ?? '');
    $_SESSION['quantity']    = max(1, (int)($_POST['quantity'] ?? 1));
}

$attendeeName  = $_SESSION['attendee_name'] ?? '';
$attendeeEmail = $_SESSION['attendee_email'] ?? '';
$ticketTier    = $_SESSION['ticket_tier'] ?? '';
$quantity    = max(1, (int) ($_SESSION['quantity'] ?? 1));

// Redirect back if someone visits this page directly without selecting a ticket
if ($attendeeName === '' || $ticketTier === '') {
    header('Location: tickets.php');
    exit;
}

// Map ticket tiers to prices in cents (adjust keys and amounts to match your tiers)
$tierPrices = [
    'general admission' => 5000,  // $50.00
    'vip'               => 7500, // $75.00
    'early bird'        => 2500   // $25.00
];

$unitPriceCents = $tierPrices[strtolower($ticketTier)] ?? 0;
$amountCents   = $unitPriceCents * $quantity;
$formattedCost = '$' . number_format($amountCents / 100, 2);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TICKETS</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/jpeg" href="img/logo.jpeg">
  <script src="https://stripe.com"></script>
  <style>
    .ticket-form {
      max-width: 480px;
      margin: 0 auto;
      padding: 24px;
      border: 1px solid #d9dee3;
      border-radius: 10px;
      background: #ffffff;
    }

    .ticket-form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }

    .ticket-form input,
    .ticket-form select {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 16px;
      border: 1px solid #b8c2cc;
      border-radius: 6px;
    }

    .ticket-form input:focus,
    .ticket-form select:focus {
      outline: 2px solid #1f6f54;
      outline-offset: 1px;
    }

    .ticket-btn {
      width: 100%;
      padding: 12px 16px;
      border: 0;
      border-radius: 6px;
      background: #1f6f54;
      color: #ffffff;
      font-weight: 700;
      cursor: pointer;
    }

    .ticket-btn:hover {
      background: #175640;
    }

    .ticket-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    #payment-element {
      margin-top: 8px;
      margin-bottom: 16px;
    }

    #error-message {
      color: #d93025;
      margin-top: 12px;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <?php include 'includes/header.php'; ?>

  <main>
    <form id="payment-form">
      <div class="ticket-form">

        <fieldset>
          <div class="donation-title">
            <legend>Ticket Payment</legend>
          </div>
        </fieldset>
        <br>

        <fieldset>
          <div class="form-group">
            <strong>Full Name:</strong> <?php echo htmlspecialchars($attendeeName, ENT_QUOTES, 'UTF-8'); ?>
          </div>
        </fieldset>
        <br>

        <fieldset>
          <div class="form-group">
            <strong>Email:</strong> <?php echo htmlspecialchars($attendeeEmail, ENT_QUOTES, 'UTF-8'); ?>
          </div>
        </fieldset>
        <br>

        <fieldset>
          <div class="form-group">
            <strong>Ticket Tier:</strong> <?php echo htmlspecialchars($ticketTier, ENT_QUOTES, 'UTF-8'); ?> (<?php echo $formattedCost; ?>)
          </div>
        </fieldset>
        <br>

        <!-- Stripe Card & Payment Inputs Mount Here -->
        <fieldset>
          <label>Card Details</label>
          <div id="card-number">
            <input type="numbers" placeholder="0123 4567 8901 2345">
          </div>
          <div id="expiration-date">
            <input type="month" placeholder="" style="height: 75%; width: 25%">
          </div>
        </fieldset>

        <button type="submit" id="submit-btn" class="ticket-btn">Submit Payment (<?php echo $formattedCost; ?>) →</button>
        <div id="error-message"></div>

      </div>
    </form>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>

</html>
