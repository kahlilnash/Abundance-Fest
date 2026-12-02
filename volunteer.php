<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VOLUNTEER</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/jpeg" href="img/logo.jpeg">
</head>

<body>
  <?php include 'includes/header.php'; ?>

  <main>

    <div class="page-header">
      <h1>Signup to Volunteer!</h1>
      <br>
      <h3>Our volunteers are at the heart of it all. Every year, we’re so grateful for the energy and support they bring—it’s a huge help and a very special part of what makes the festival possible. Join the team and help us co-create the magic!</h3>
    </div>
    <section class="page-section section-one">
      <div class="sticky-content">
        <iframe 
        class="google-form"
        src="https://docs.google.com/forms/d/e/1FAIpQLSe_RP02kO4AXOfqnu69B3OqxVTJx9HKsIilEDo_nhp7_Slkog/viewform" 
        height="800">
        Loading…
        </iframe>
      </div>
    </section>
    <!-- <div class="volunteer-container">
    <form action=" " method="post">

      <h1><label for="volunteer" class="volunteer">Volunteer Form</label></h1>

      <label for="full_name">Full Name: </label>
      <input type="text" placeholder="Full Name" required>

      <label for="email">Email: </label>
      <input type="email" placeholder="Email" required>

      <label for="phone_number">Phone Number: </label>
      <input type="tel" inputmode="numeric" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required>
      
      <label for="socials">Socials: </label>
      <textarea id="socials" name="socials" rows="4" placeholder="Socials" required></textarea>

      <label for="e-contact">Emergency Contact: </label>
      <textarea id="e-contact" name="e-contact"rows="2" placeholder="Emergency Contact (Name/Phone Number)" required></textarea>

      <label for="About">Tell us a little bit about yourself and why you feel called to volunteer at AbunDANCE Fest.</label>
      <textarea id="socials" name="socials" rows="8" placeholder="About Me" required></textarea>

      <div class="radio-group">
      <p>Have you volunteered at AbunDANCE or similar events before?</p>
      <br>
      <fieldset>
      <label for="volunteered_yes" class="radio-option">
        <input type="radio" id="volunteered_yes" name="volunteered" value="yes" required>
        Yes
      </label>

      <label for="volunteered_no" class="radio-option">
        <input type="radio" id="volunteered_no" name="volunteered" value="no">
        No
      </label>
      </div>
      </fieldset>

      <label for="volunteer_yes">If yes, what kind of roles or experience have you had in the past?</label>
      <textarea id="volunteer_yes" name="volunteer_yes" rows="8" placeholder="Volunteer Experience" required></textarea>

      <label for="passions">What are your strengths, passions, or special skills you’d like to offer?
(e.g., hospitality, building, organization, music, wellness, flow, creativity, tech, etc.)</label>
      <textarea id="passions" name="passions" rows="8" placeholder="Passions" required></textarea>

      <input type="submit">
    </form>
    </div> -->
  </main>
  <?php include 'includes/footer.php'; ?>
</body>

</html>