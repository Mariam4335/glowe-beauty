<?php
require_once __DIR__ . '/../config.php';
$current = basename($_SERVER['PHP_SELF']);
function active($file) { global $current; return $current === $file ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?> | Glowé Beauty</title>
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/<?= $pageCss ?>">
</head>
<body>
<header class="topbar">
  <a class="logo" href="index.php">Glow<span>é</span></a>
  <button id="menuBtn" aria-label="Menu">&#9776;</button>
  <nav>
    <ul class="menu" id="mainMenu">
      <li><a class="<?= active('index.php') ?>" href="index.php">Home</a></li>
      <li class="dropdown">
        <a class="<?= active('products.php') ?>" href="products.php">Products &#9662;</a>
        <ul class="submenu">
          <li><a href="products.php?cat=Makeup">Makeup</a></li>
          <li><a href="products.php?cat=Skincare">Skincare</a></li>
          <li><a href="products.php?cat=Fragrance">Fragrance</a></li>
          <li><a href="products.php?cat=Tools">Tools</a></li>
          <li><a href="products.php?cat=Haircare">Haircare</a></li>
        </ul>
      </li>
      <li><a class="<?= active('tips.php') ?>" href="tips.php">Beauty Tips</a></li>
      <li><a class="<?= active('about.php') ?>" href="about.php">About</a></li>
      <li><a class="<?= active('contact.php') ?>" href="contact.php">Contact</a></li>
    </ul>
  </nav>
</header>
