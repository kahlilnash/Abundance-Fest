<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TICKETS</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/jpeg" href="img/logo.jpeg">
</head>

<style>
  .ticket-form {
    max-width: 480px;
    margin: 20px auto;
    padding: 24px;
    border: 1px solid #d9dee3;
    border-radius: 10px;
    background: #ffffff;
  }

  .ticket-form fieldset {
    border: 1px solid #d9dee3;
    border-radius: 8px;
    padding: 12px;
  }

  .ticket-form .form-group {
    padding: 12px 16px;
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
    margin-bottom: 0;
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
</style>


<body>
  <?php include 'includes/header.php'; ?>

  <main>
    <form action="ticket-payment.php" method="POST">
      <div class="ticket-form">

          <fieldset>
            <div class="donation-title">
            <legend>Tickets</legend>
            </div>
          </fieldset>
          <br>
          <fieldset>
          <div class="form-group">
            <label for="attendee_name">Full Name</label>
            <input type="text" id="attendee_name" name="attendee_name" required>
          </div>

          <div class="form-group">
            <label for="attendee_email">Email for E-Ticket</label>
            <input type="email" id="attendee_email" name="attendee_email" required>
          </div>

          <div class="form-group">
            <label for="ticket_tier">Ticket Tier</label>
            <select id="ticket_tier" name="ticket_tier" required>
              <option value="General Admission">General Admission ($50)</option>
              <option value="VIP">VIP Access ($75)</option>
              <option value="Early Bird">Early Bird ($25)</option>              
            </select>
          </div>

          <div class="form-group">
            <label for="quantity">Number of Tickets</label>
            <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" required>
          </div>
          </fieldset>
          <br>
          <button type="submit">Continue to payment →</button>
      </div>
    </form>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>

</html>