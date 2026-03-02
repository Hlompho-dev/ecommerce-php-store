<?php
$orderId = (int)($_SESSION["last_order_id"] ?? 0);
?>

<section class="cartwrap">
  <div class="carthead">
    <h1 class="carttitle">Thank you 🎉</h1>
    <p class="cartsub">Your order has been placed successfully.</p>
  </div>

  <div class="cartbox" style="padding:18px;">
    <p style="font-weight:800;">Order Number:</p>
    <p style="font-size:22px;font-weight:900;margin-top:6px;">#<?= $orderId ?: "—" ?></p>

    <div class="cartactions" style="padding:0;margin-top:14px;">
      <a class="btn" href="index.php?page=products">Continue shopping</a>
      <a class="btn ghost" href="index.php">Home</a>
    </div>
  </div>
</section>