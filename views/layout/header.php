<?php
// Calculate cart count properly (NEW cart structure)
$cartCount = 0;

if (function_exists("cart_count")) {
  $cartCount = cart_count();
} else {
  $cart = $_SESSION["cart"] ?? [];
  if (is_array($cart)) {
    foreach ($cart as $it) {
      if (is_array($it) && isset($it["qty"])) {
        $cartCount += (int)$it["qty"];
      }
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ecommerce Site</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAV -->
<nav class="nav">
  <div class="logo">
    <a href="index.php">LUXE</a>
  </div>

  <div class="links">
    <a href="index.php">Home</a>
    <a href="index.php?page=products">Shop</a>

    <!-- Cart with badge -->
    <a href="index.php?page=cart" style="position:relative;">
      Cart
      <?php if ($cartCount > 0): ?>
        <span style="
          position:absolute;
          top:-10px;
          right:-14px;
          min-width:20px;
          height:20px;
          display:inline-flex;
          align-items:center;
          justify-content:center;
          border-radius:999px;
          background:var(--accent);
          color:#fff;
          font-weight:900;
          font-size:12px;
          padding:0 6px;">
          <?= (int)$cartCount ?>
        </span>
      <?php endif; ?>
    </a>
  </div>
</nav>

<main>

<?php if (!empty($_SESSION["flash"])): ?>
  <div style="
    max-width:1100px;
    margin:14px auto 0;
    padding:12px 14px;
    border-radius:14px;
    background:rgba(255,80,80,.14);
    border:1px solid rgba(255,80,80,.25);
    font-weight:900;">
    <?= htmlspecialchars($_SESSION["flash"]) ?>
  </div>
  <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>