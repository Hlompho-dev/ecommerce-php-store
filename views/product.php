<?php
$slug = $_GET["slug"] ?? "";

$stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
  echo "<section class='cartwrap'><p>Product not found.</p></section>";
  return;
}

$stock = (int)($product["stock_qty"] ?? 0);

// sizes from DB: "S,M,L,XL"
$sizesRaw = trim((string)($product["sizes"] ?? "S,M,L,XL"));
$sizes = array_values(array_filter(array_map("trim", explode(",", $sizesRaw))));
if (!$sizes) $sizes = ["S","M","L","XL"];

$img = !empty($product["image"]) ? $product["image"] : "placeholder.jpg";
?>

<section class="pdetail">
  <div class="pdetail-media reveal">
    <div class="pdetail-img"
      style="background-image:url('assets/images/<?= htmlspecialchars($img) ?>')">
    </div>
  </div>

  <div class="pdetail-info">
    <div class="kicker reveal">
      <span class="pill dark"><?= $stock > 0 ? "In Stock" : "Sold Out" ?></span>
      <span class="muted">•</span>
      <span class="muted"><?= htmlspecialchars($product["category"] ?? "Collection") ?></span>
    </div>

    <h1 class="pdetail-title reveal"><?= htmlspecialchars($product["name"]) ?></h1>

    <p class="pdetail-sub reveal">
      <?= htmlspecialchars($product["description"] ?? "Premium essentials built for everyday confidence.") ?>
    </p>

    <div class="pdetail-row reveal">
      <div class="pdetail-price">R<?= number_format((float)$product["price"], 2) ?></div>
      <div class="pdetail-note">
        <?= $stock > 0 ? "Available: ".$stock : "Out of stock" ?>
      </div>
    </div>

    <!-- IMPORTANT: no reveal class here (prevents click-blocking) -->
    <form method="post" class="pdetail-actions" action="index.php?action=add_to_cart">
      <input type="hidden" name="id" value="<?= (int)$product["id"] ?>">

      <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
        <div>
          <label style="font-weight:900;font-size:12px;opacity:.8;display:block;margin-bottom:6px;">Choose size *</label>
          <select name="size" class="qtyinput" style="width:220px;" required <?= $stock <= 0 ? "disabled" : "" ?>>
            <option value="">Select size…</option>
            <?php foreach ($sizes as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label style="font-weight:900;font-size:12px;opacity:.8;display:block;margin-bottom:6px;">Qty</label>
          <input class="qtyinput" type="number" name="qty" min="1" value="1"
                 style="width:120px;" required <?= $stock <= 0 ? "disabled" : "" ?>>
        </div>

        <div>
          <button class="btn" type="submit"
            <?= $stock <= 0 ? "disabled style='opacity:.6;cursor:not-allowed;'" : "" ?>>
            Add to cart
          </button>
        </div>

        <div>
          <a class="btn ghost" href="index.php?page=products">Back to shop</a>
        </div>
      </div>
    </form>
  </div>
</section>