<?php
$pageTitle = 'Beauty Tips';
$pageCss = 'tips.css';
$pageJs = 'tips.js';
include 'includes/header.php';
?>
<section class="container">
  <h1 class="section-title">Beauty Tips</h1>

  <div class="toc">
    <strong>Jump to:</strong>
    <a href="#skincare">Skincare</a>
    <a href="#makeup">Makeup</a>
    <a href="#routine">Daily Routine</a>
  </div>

  <div class="block" id="skincare">
    <h2>Skincare Tips</h2>
    <div class="acc">
      <button class="acc-btn">Always wear sunscreen</button>
      <div class="acc-body"><p>UV rays cause early aging. Use SPF 30+ every day, even when it is cloudy.</p></div>
    </div>
    <div class="acc">
      <button class="acc-btn">Moisturize twice a day</button>
      <div class="acc-body"><p>Even oily skin needs hydration. Choose a light gel cream for the morning and a richer one at night.</p></div>
    </div>
    <div class="acc">
      <button class="acc-btn">Remove makeup before bed</button>
      <div class="acc-body"><p>Sleeping with makeup clogs pores and causes breakouts.</p></div>
    </div>
  </div>

  <div class="block" id="makeup">
    <h2>Makeup Tips</h2>
    <div class="acc">
      <button class="acc-btn">Prep your skin first</button>
      <div class="acc-body"><p>A good moisturizer makes foundation and powder blend smoothly.</p></div>
    </div>
    <div class="acc">
      <button class="acc-btn">Blend, blend, blend</button>
      <div class="acc-body"><p>Use a soft brush to blend blush and contour for a natural finish.</p></div>
    </div>
  </div>

  <div class="block" id="routine">
    <h2>Daily Routine</h2>
    <table class="routine">
      <thead><tr><th>Step</th><th>Morning</th><th>Night</th></tr></thead>
      <tbody>
        <tr><td>1</td><td>Gentle cleanser</td><td>Makeup remover + cleanser</td></tr>
        <tr><td>2</td><td>Serum (Vitamin C)</td><td>Serum</td></tr>
        <tr><td>3</td><td>Moisturizer</td><td>Rich night cream</td></tr>
        <tr><td>4</td><td>Sunscreen SPF 30+</td><td>Lip balm</td></tr>
      </tbody>
    </table>
  </div>
  <p class="center"><a class="btn" href="index.php">&larr; Back to Home</a> <a class="btn outline" href="#skincare">Back to top of tips</a></p>
</section>
<?php include 'includes/footer.php'; ?>
