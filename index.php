<?php
$pageTitle = 'Home';
$pageCss = 'home.css';
$pageJs = 'home.js';
include 'includes/header.php';

$featured = [];
if ($conn) {
    $res = $conn->query("SELECT * FROM products WHERE featured = 1 LIMIT 3");
    if ($res) { while ($row = $res->fetch_assoc()) { $featured[] = $row; } }
}
?>
<section class="hero">
  <div class="hero-text">
    <p class="date-box">Today is <strong id="liveDate"><?= date('l, d F Y') ?></strong> &middot; <span id="liveClock"></span></p>
    <h1>Discover Your <span class="shine">Natural Glow</span></h1>
    <p id="tagline" class="tagline">Cruelty-free makeup &amp; skincare you will love.</p>
    <a class="btn" href="products.php">Shop Now</a>
    <a class="btn outline" href="#why">Why Glowé?</a>
  </div>
  <img class="hero-img" src="images/lipstick.jpg" alt="Glowé lipstick">
</section>

<nav class="anchor-nav">
  <a href="#featured">Featured</a>
  <a href="#why">Why Glowé</a>
  <a href="#offer">Special Offer</a>
</nav>

<section class="container" id="featured">
  <h2 class="section-title">Featured Products</h2>
  <?php if (!$conn): ?>
    <p class="notice">Products are temporarily unavailable. Please try again later.</p>
  <?php else: ?>
  <div class="cards">
    <?php foreach ($featured as $p): ?>
    <div class="card reveal">
      <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
      <h3><?= htmlspecialchars($p['name']) ?></h3>
      <p><?= htmlspecialchars($p['description']) ?></p>
      <p class="price">$<?= number_format($p['price'], 2) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <p class="center"><a class="btn" href="products.php">See All Products</a></p>
</section>

<section class="container" id="why">
  <h2 class="section-title">Why Glowé?</h2>
  <table class="why-table reveal">
    <thead><tr><th>Feature</th><th>Glowé Beauty</th><th>Typical Brands</th></tr></thead>
    <tbody>
      <tr><td>Cruelty-free</td><td>&#10004; Always</td><td>Sometimes</td></tr>
      <tr><td>Natural ingredients</td><td>&#10004; Yes</td><td>Rarely</td></tr>
      <tr><td>Dermatologist tested</td><td>&#10004; Yes</td><td>Sometimes</td></tr>
      <tr><td>Affordable prices</td><td>&#10004; Yes</td><td>Often expensive</td></tr>
    </tbody>
  </table>
</section>

<section class="container" id="offer">
  <div class="offer reveal">
    <h2>Free shipping on orders above $50!</h2>
    <p>Use code <strong>GLOW10</strong> for 10% off your first order.</p>
    <a class="btn" href="contact.php">Contact Us to Order</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
