<?php
$pageTitle = 'Products';
$pageCss = 'products.css';
$pageJs = 'products.js';
include 'includes/header.php';

$cat = isset($_GET['cat']) ? $_GET['cat'] : 'All';
$products = [];
if ($conn) {
    if ($cat !== 'All') {
        $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY name");
        $stmt->bind_param('s', $cat);
        $stmt->execute();
        $res = $stmt->get_result();
    } else {
        $res = $conn->query("SELECT * FROM products ORDER BY name");
    }
    if ($res) { while ($row = $res->fetch_assoc()) { $products[] = $row; } }
}
$cats = ['All', 'Makeup', 'Skincare', 'Fragrance', 'Tools', 'Haircare'];
?>
<section class="container">
  <h1 class="section-title">Our Products</h1>

  <div class="filters">
    <?php foreach ($cats as $c): ?>
      <a class="chip <?= $c === $cat ? 'on' : '' ?>" href="products.php?cat=<?= urlencode($c) ?>"><?= $c ?></a>
    <?php endforeach; ?>
  </div>

  <div class="tools">
    <input type="text" id="search" placeholder="Search products...">
    <span class="wish">&#9825; Wishlist: <strong id="wishCount">0</strong></span>
  </div>

  <?php if (!$conn): ?>
    <p class="notice">Products are temporarily unavailable. Please try again later.</p>
  <?php elseif (!$products): ?>
    <p class="notice">No products found in this category.</p>
  <?php else: ?>
  <div class="grid" id="grid">
    <?php foreach ($products as $p): ?>
    <div class="item" data-name="<?= htmlspecialchars(strtolower($p['name'])) ?>" data-id="<?= $p['id'] ?>">
      <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
      <span class="tag"><?= htmlspecialchars($p['category']) ?></span>
      <h3><?= htmlspecialchars($p['name']) ?></h3>
      <p><?= htmlspecialchars($p['description']) ?></p>
      <p class="price">$<?= number_format($p['price'], 2) ?></p>
      <button class="btn wish-btn" type="button">&#9825; Add to Wishlist</button>
    </div>
    <?php endforeach; ?>
  </div>
  <p id="empty" class="notice" style="display:none">No products match your search.</p>
  <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
