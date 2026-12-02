<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DONATE</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/jpeg" href="img/logo.jpeg">
</head>

<body>
  <style>
.donate-form {
  max-width: 480px;
  margin: 0 auto;
  padding: 24px;
  border: 1px solid #d9dee3;
  border-radius: 10px;
  background: #ffffff;
}

.donate-form fieldset {
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 16px;
  margin-bottom: 16px;
}

.donate-form label {
  display: block;
  padding: 6px 0;
  margin-bottom: 4px;
  font-weight: 600;
}

.donate-form input:not([type="radio"]):not([type="checkbox"]),
.donate-form select,
.donate-form textarea {
  width: 100%;
  padding: 12px 14px;
  margin-top: 6px;
  margin-bottom: 14px;
  border: 1px solid #b8c2cc;
  border-radius: 6px;
  font-family: inherit;
}

.donate-form input[type="radio"],
.donate-form input[type="checkbox"] {
  width: auto;
  margin-right: 8px;
}

.donate-form input,
.donate-form select {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 16px;
  border: 1px solid #b8c2cc;
  border-radius: 6px;
}

.donate-form input:focus,
.donate-form select:focus,
.donate-form textarea:focus {
  outline: 2px solid #1f6f54;
  outline-offset: 1px;
}

.donate-btn {
  width: 100%;
  padding: 12px 16px;
  border: 0;
  border-radius: 6px;
  background: #1f6f54;
  color: #ffffff;
  font-weight: 700;
  cursor: pointer;
}

.donate-btn:hover {
  background: #175640;
}

.donation-amount {
  text-align: center;
}

  </style>
  <?php include 'includes/header.php'; ?>

  <main>
    <form action="donation.php" method="POST">
      <div class="donate-form">
      <input type="hidden" name="access_key" value="YOUR_ACCESS_KEY" />
      <input type="hidden" name="_subject"   value="New donation intent" />
      
      <fieldset>
        <div class="donation-title">
        <legend>Donation Form</legend>
        </div>
      </fieldset>
      <br>
      <fieldset>
        <legend>Your details</legend>
        <label for="fname">Full name<input name="name" required /></label>
        <label for="email">Email<input name="email" type="email" required /></label>
        <label for="anonym">Make this donation anonymous
          <input type="checkbox" name="anonymous" value="yes" />
        </label>
        <label for="note">Note (optional)</label>
          <div class="note-area">
          <textarea name="note" rows="3"></textarea>
          </div>
      </fieldset>

      <fieldset>
        <legend>Donation amount</legend>
        <div class="donation-amount">
        <label><input type="radio" name="amount" value="25" required /> $25</label>
        <label><input type="radio" name="amount" value="50" /> $50</label>
        <label><input type="radio" name="amount" value="100" /> $100</label>
        <label><input type="radio" name="amount" value="250" /> $250</label>
        <label>
          Custom amount: $<input name="amount_custom" type="number" min="1" step="1" />
        </label>
        <div class="donation-amount">
      </fieldset>

      <fieldset>
        <legend>Frequency</legend>
        <label><input type="radio" name="frequency" value="one-time" checked /> One-time</label>
        <label><input type="radio" name="frequency" value="monthly" /> Monthly (recurring)</label>
      </fieldset>

      <input type="checkbox" name="botcheck" style="display:none" tabindex="-1" />
      <button type="submit">Continue to payment →</button>
      </div>
    </form>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>

</html>