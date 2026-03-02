<?php
$cart = $_SESSION["cart"] ?? [];
if (!$cart) {
  echo '<section class="cartwrap"><div class="cartempty"><p>Your cart is empty.</p><a class="btn" href="index.php?page=products">Shop products</a></div></section>';
  return;
}

$error = $_SESSION["checkout_error"] ?? "";
unset($_SESSION["checkout_error"]);
?>

<section class="cartwrap">
  <div class="carthead">
    <h1 class="carttitle">Checkout</h1>
    <p class="cartsub">Enter your details to place the order (no payment yet).</p>
  </div>

  <?php if ($error): ?>
    <div style="padding:14px 16px;border-radius:16px;background:rgba(255,80,80,.12);border:1px solid rgba(255,80,80,.25);font-weight:800;margin-bottom:14px;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div class="cartbox" style="padding:18px;">
    <form method="post" action="index.php?action=place_order">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
          <label style="font-weight:900;font-size:12px;opacity:.8;">Full name *</label>
          <input class="qtyinput" style="width:100%;" name="full_name" required>
        </div>
        <div>
          <label style="font-weight:900;font-size:12px;opacity:.8;">Email *</label>
          <input class="qtyinput" style="width:100%;" type="email" name="email" required>
        </div>
        <div>
          <label style="font-weight:900;font-size:12px;opacity:.8;">Phone *</label>
          <input class="qtyinput" style="width:100%;" name="phone" required>
        </div>
        <div>
          <label style="font-weight:900;font-size:12px;opacity:.8;">Country *</label>
          <input class="qtyinput" style="width:100%;" name="country" value="Lesotho" required>
        </div>
      </div>

      <div style="margin-top:12px;">
        <label style="font-weight:900;font-size:12px;opacity:.8;">Address line *</label>
        <input class="qtyinput" style="width:100%;" name="address_line" required>
      </div>

      <div style="margin-top:12px;">
        <label style="font-weight:900;font-size:12px;opacity:.8;">City/Town *</label>
        <input class="qtyinput" style="width:100%;" name="city" required>
      </div>

      <div style="margin-top:12px;">
        <label style="font-weight:900;font-size:12px;opacity:.8;">Order notes (optional)</label>
        <textarea class="qtyinput" style="width:100%;min-height:90px;" name="notes"></textarea>
      </div>

      <div class="cartactions" style="padding:0;margin-top:14px;">
        <button class="btn" type="submit">Place order</button>
        <a class="btn ghost" href="index.php?page=cart">Back to cart</a>
      </div>
    </form>
  </div>
</section>