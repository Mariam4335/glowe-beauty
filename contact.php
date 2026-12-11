<?php
$pageTitle = 'Contact';
$pageCss = 'contact.css';
$pageJs = 'contact.js';
include 'includes/header.php';

$status = '';
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) { $old[$k] = trim($_POST[$k] ?? ''); }
    if ($old['name'] === '' || $old['subject'] === '' || strlen($old['message']) < 10 || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $status = 'invalid';
    } elseif (!$conn) {
        $status = 'dberror';
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $old['name'], $old['email'], $old['subject'], $old['message']);
        if ($stmt->execute()) {
            $status = 'ok';
            $old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
        } else {
            $status = 'dberror';
        }
    }
}
?>
<section class="container">
  <h1 class="section-title">Contact Us</h1>
  <div class="contact-wrap">
    <div class="info">
      <h2>Get in touch</h2>
      <p>Have a question about a product or an order? Send us a message and we will reply within 24 hours.</p>
      <p>&#128205; Alexandria, Egypt</p>
      <p>&#9993; hello@glowe-beauty.com</p>
      <p>&#128222; +20 100 000 0000</p>
      <p><a class="btn outline" href="index.php">&larr; Back to Home</a></p>
    </div>

    <form method="post" action="contact.php" id="contactForm" novalidate>
      <?php if ($status === 'ok'): ?><p class="msg good">Thank you! Your message has been sent.</p><?php endif; ?>
      <?php if ($status === 'invalid'): ?><p class="msg bad">Please fill in all fields correctly.</p><?php endif; ?>
      <?php if ($status === 'dberror'): ?><p class="msg bad">Sorry, we could not save your message. Try again later.</p><?php endif; ?>

      <label for="name">Your Name</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name']) ?>">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
      <label for="subject">Subject</label>
      <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($old['subject']) ?>">
      <label for="message">Message <small id="counter">0 / 500</small></label>
      <textarea id="message" name="message" rows="5" maxlength="500"><?= htmlspecialchars($old['message']) ?></textarea>
      <p id="jsError" class="msg bad" style="display:none"></p>
      <button class="btn" type="submit">Send Message</button>
    </form>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
