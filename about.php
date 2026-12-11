<?php
$pageTitle = 'About Us';
$pageCss = 'about.css';
$pageJs = 'about.js';
include 'includes/header.php';
?>
<section class="about-hero">
  <h1>Our Story</h1>
  <p>Beauty that feels good, for you and for the planet.</p>
</section>

<section class="container">
  <div class="story">
    <img src="images/cream.jpg" alt="Hydra cream" class="reveal">
    <div class="reveal">
      <h2>Who we are</h2>
      <p>Glowé Beauty started as a small idea: makeup and skincare that are gentle, affordable and cruelty-free. Today we help thousands of customers feel confident in their own skin.</p>
      <p>Every formula is tested by dermatologists and made with carefully selected ingredients.</p>
    </div>
  </div>
</section>

<section class="container">
  <h2 class="section-title">Glowé in Numbers</h2>
  <div class="stats">
    <div class="stat"><span class="num" data-target="10">0</span><p>Signature Products</p></div>
    <div class="stat"><span class="num" data-target="5000">0</span><p>Happy Customers</p></div>
    <div class="stat"><span class="num" data-target="100">0</span><p>% Cruelty-Free</p></div>
    <div class="stat"><span class="num" data-target="5">0</span><p>Product Categories</p></div>
  </div>
</section>

<section class="container">
  <h2 class="section-title">Our Values</h2>
  <div class="values">
    <div class="value reveal"><h3>Cruelty-Free</h3><p>We never test on animals.</p></div>
    <div class="value reveal"><h3>Natural Care</h3><p>Plant-based ingredients that care for your skin.</p></div>
    <div class="value reveal"><h3>For Everyone</h3><p>Shades and formulas for all skin types.</p></div>
  </div>
  <p class="center"><a class="btn" href="index.php">&larr; Back to Home</a></p>
</section>
<?php include 'includes/footer.php'; ?>
