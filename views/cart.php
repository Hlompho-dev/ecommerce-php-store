<?php
// views/cart.php
$cart = $_SESSION["cart"] ?? [];
if (!is_array($cart)) $cart = [];

// normalize old format if any
if ($cart && array_keys($cart) !== range(0, count($cart) - 1)) {
  $new = [];
  foreach ($cart as $id => $qty) $new[] = ["id"=>(int)$id,"size"=>"","qty"=>(int)$qty];
  $_SESSION["cart"] = $cart = $new;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $action = $_POST["action"] ?? "";

  if ($action === "update") {
    $index = (int)($_POST["index"] ?? -1);
    $qty = (int)($_POST["qty"] ?? 0);
    if (isset($cart[$index])) {
      if ($qty <= 0) {
        array_splice($cart, $index, 1);
      } else {
        $cart[$index]["qty"] = $qty;
      }
      $_SESSION["cart"] = $cart;
    }
    header("Location: index.php?page=cart");
    exit;
  }

  if ($action === "remove") {
    $index = (int)($_POST["index"] ?? -1);
    if (isset($cart[$index])) {
      array_splice($cart, $index, 1);
      $_SESSION["cart"] = $cart;
    }
    header("Location: index.php?page=cart");
    exit;
  }

  if ($action === "clear") {
    unset($_SESSION["cart"]);
    header("Location: index.php?page=cart");
    exit;
  }
}

echo '<section class="cartwrap">';
echo '<div class="carthead">';
echo '<h1 class="carttitle">Your Cart</h1>';
echo '<p class="cartsub">Sizes selected • stock checked at checkout.</p>';
echo '</div>';

if (!$cart) {
  echo '<div class="cartempty">';
  echo '<p>Your cart is empty.</p>';
  echo '<a class="btn" href="index.php?page=products">Shop products</a> ';
  echo '<a class="btn ghost" href="index.php">Back home</a>';
  echo '</div>';
  echo '</section>';
  return;
}

// load products
$ids = array_values(array_unique(array_map(fn($it)=>(int)$it["id"], $cart)));
$placeholders = implode(",", array_fill(0, count($ids), "?"));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
$map = [];
foreach ($items as $it) $map[(int)$it["id"]] = $it;

$total = 0;
?>

<div class="cartbox">
  <?php foreach ($cart as $i => $it):
    $pid = (int)$it["id"];
    $qty = (int)$it["qty"];
    $size = trim((string)$it["size"]);

    if (!isset($map[$pid])) continue;
    $p = $map[$pid];

    $price = (float)$p["price"];
    $line = $price * $qty;
    $total += $line;
  ?>
    <div class="cartrow">
      <div class="cartleft">
        <div class="cartthumb" style="background-image:url('assets/images/<?= htmlspecialchars($p["image"] ?? "placeholder.jpg") ?>')"></div>
        <div>
          <div class="cartname"><?= htmlspecialchars($p["name"]) ?></div>
          <div class="cartmeta">
            <?= htmlspecialchars($p["category"] ?? "Collection") ?>
            <?= $size !== "" ? " • Size: ".htmlspecialchars($size) : "" ?>
          </div>
        </div>
      </div>

      <div class="cartright">
        <form method="post" style="display:flex;gap:10px;align-items:center;">
          <input type="hidden" name="action" value="update">
          <input type="hidden" name="index" value="<?= (int)$i ?>">
          <label class="qtylabel" for="qty_<?= (int)$i ?>">Qty</label>
          <input class="qtyinput" id="qty_<?= (int)$i ?>" type="number" min="0" name="qty" value="<?= $qty ?>" style="width:94px;">
          <button class="btn" type="submit">Update</button>
        </form>

        <form method="post" style="margin-top:8px;">
          <input type="hidden" name="action" value="remove">
          <input type="hidden" name="index" value="<?= (int)$i ?>">
          <button class="removebtn" type="submit">Remove</button>
        </form>

        <div style="margin-top:12px;font-weight:900;">R<?= number_format($line, 2) ?></div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="carttotal">
    <span>Total</span>
    <strong>R<?= number_format($total, 2) ?></strong>
  </div>

  <div class="cartactions" style="gap:12px;display:flex;flex-wrap:wrap;">
    <a class="btn ghost" href="index.php?page=products">Continue shopping</a>
    <a class="btn" href="index.php?page=checkout">Checkout</a>

    <form method="post" style="display:inline;">
      <input type="hidden" name="action" value="clear">
      <button class="btn ghost" type="submit">Clear cart</button>
    </form>
  </div>
</div>

</section>