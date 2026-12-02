<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ABUNDANCE FEST</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/jpeg" href="img/logo.jpeg">
</head>

<body class="home-page">
  <?php include 'includes/header.php'; ?>

  <main class="scroll-container">

    <section class="page-section section-one">
      <div class="sticky-content">
        <section class="hero-container">
            <video class="bg-video" autoplay muted loop playsinline preload="auto" poster="first-frame.webp">
              <source src="vid/thrucrowd.mp4" type="video/mp4">
            </video>
        </section>
      </div>
    </section>
    
    <section class="page-section section-two">
      <div class="sticky-content">
        <h1>SITE MAP</h1>
      </div>
    </section>

    <section class="page-section section-three">
      <div class="sticky-content">
        <h2>Art & Workshops</h2>
        <p>This section lists the artists and workshops.</p>
      </div>
    </section>
  </main>
  <?php include 'includes/footer.php'; ?>
</body>

</html>