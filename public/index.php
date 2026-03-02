<?php
session_start();
require __DIR__ . "/../app/db.php";

/**
 * Cart helpers:
 * cart = array of items: [ ["id"=>int,"size"=>string,"qty"=>int], ... ]
 */
function cart_normalize() {
  if (!isset($_SESSION["cart"])) { $_SESSION["cart"] = []; return; }
  // migrate old format (id=>qty) to new format
  if (is_array($_SESSION["cart"]) && $_SESSION["cart"] && array_keys($_SESSION["cart"]) !== range(0, count($_SESSION["cart"]) - 1)) {
    $new = [];
    foreach ($_SESSION["cart"] as $id => $qty) {
      $new[] = ["id" => (int)$id, "size" => "", "qty" => (int)$qty];
    }
    $_SESSION["cart"] = $new;
  }
  if (!is_array($_SESSION["cart"])) $_SESSION["cart"] = [];
}

function cart_add($id, $size, $qty) {
  cart_normalize();
  $id = (int)$id;
  $qty = (int)$qty;
  $size = trim((string)$size);

  if ($id <= 0 || $qty < 1) return;

  // merge same product+size
  foreach ($_SESSION["cart"] as &$item) {
    if ((int)$item["id"] === $id && (string)$item["size"] === $size) {
      $item["qty"] = (int)$item["qty"] + $qty;
      return;
    }
  }
  $_SESSION["cart"][] = ["id"=>$id, "size"=>$size, "qty"=>$qty];
}

function cart_count() {
  cart_normalize();
  $sum = 0;
  foreach ($_SESSION["cart"] as $it) $sum += (int)($it["qty"] ?? 0);
  return $sum;
}

/**
 * ADD TO CART (POST): requires size
 * Endpoint: index.php?action=add_to_cart
 */
if ($_SERVER["REQUEST_METHOD"] === "POST" && (($_GET["action"] ?? "") === "add_to_cart")) {
  $id  = (int)($_POST["id"] ?? 0);
  $qty = (int)($_POST["qty"] ?? 1);
  $size = trim($_POST["size"] ?? "");

  // must choose size
  if ($size === "") {
    $_SESSION["flash"] = "Please choose a size first.";
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "index.php?page=products"));
    exit;
  }

  // stock check (overall)
  $stmt = $pdo->prepare("SELECT stock_qty, sizes FROM products WHERE id = ? LIMIT 1");
  $stmt->execute([$id]);
  $p = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$p) {
    $_SESSION["flash"] = "Product not found.";
    header("Location: index.php?page=products");
    exit;
  }

  $available = (int)$p["stock_qty"];
  if ($available <= 0) {
    $_SESSION["flash"] = "Sorry, this item is out of stock.";
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "index.php?page=products"));
    exit;
  }

  if ($qty < 1) $qty = 1;

  // Check cart total requested for this product across sizes vs stock (simple rule)
  cart_normalize();
  $requested = $qty;
  foreach ($_SESSION["cart"] as $it) {
    if ((int)$it["id"] === $id) $requested += (int)$it["qty"];
  }
  if ($requested > $available) {
    $_SESSION["flash"] = "Only {$available} left in stock.";
    header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "index.php?page=products"));
    exit;
  }

  cart_add($id, $size, $qty);
  header("Location: index.php?page=cart");
  exit;
}

/**
 * DEMO PAY NOW (POST): prevent checkout if out of stock, and reduce stock
 * Endpoint: index.php?action=demo_pay
 */
if ($_SERVER["REQUEST_METHOD"] === "POST" && (($_GET["action"] ?? "") === "demo_pay")) {
  cart_normalize();
  $cart = $_SESSION["cart"] ?? [];
  if (!$cart) { header("Location: index.php?page=cart"); exit; }

  $full_name = trim($_POST["full_name"] ?? "");
  $email     = trim($_POST["email"] ?? "");
  $phone     = trim($_POST["phone"] ?? "");
  $address   = trim($_POST["address_line"] ?? "");
  $city      = trim($_POST["city"] ?? "");
  $country   = trim($_POST["country"] ?? "");
  $notes     = trim($_POST["notes"] ?? "");

  if ($full_name === "" || $email === "" || $phone === "" || $address === "" || $city === "" || $country === "") {
    $_SESSION["checkout_error"] = "Please fill in all required fields.";
    header("Location: index.php?page=checkout");
    exit;
  }

  // Collect product ids
  $ids = [];
  foreach ($cart as $it) $ids[] = (int)$it["id"];
  $ids = array_values(array_unique($ids));

  $placeholders = implode(",", array_fill(0, count($ids), "?"));
  $stmt = $pdo->prepare("SELECT id, name, price, stock_qty FROM products WHERE id IN ($placeholders)");
  $stmt->execute($ids);
  $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $map = [];
  foreach ($items as $p) $map[(int)$p["id"]] = $p;

  // Aggregate qty per product id
  $qtyById = [];
  foreach ($cart as $it) {
    $pid = (int)$it["id"];
    $q = (int)$it["qty"];
    $qtyById[$pid] = ($qtyById[$pid] ?? 0) + $q;
  }

  // Validate stock
  foreach ($qtyById as $pid => $q) {
    if (!isset($map[$pid])) {
      $_SESSION["checkout_error"] = "A product in your cart no longer exists.";
      header("Location: index.php?page=cart");
      exit;
    }
    $stock = (int)$map[$pid]["stock_qty"];
    if ($q > $stock) {
      $_SESSION["checkout_error"] = "Not enough stock for: ".$map[$pid]["name"].". Available: {$stock}.";
      header("Location: index.php?page=cart");
      exit;
    }
  }

  // Build order lines (include size for display)
  $total = 0;
  $orderLines = [];
  foreach ($cart as $it) {
    $pid = (int)$it["id"];
    if (!isset($map[$pid])) continue;

    $p = $map[$pid];
    $unit = (float)$p["price"];
    $qty = (int)$it["qty"];
    $size = trim((string)$it["size"]);

    $line = $unit * $qty;
    $total += $line;

    $orderLines[] = [
      "product_id" => $pid,
      "product_name" => (string)$p["name"] . ($size !== "" ? " (Size: {$size})" : ""),
      "unit_price" => $unit,
      "quantity" => $qty,
      "line_total" => $line,
    ];
  }

  if ($total <= 0 || !$orderLines) { header("Location: index.php?page=cart"); exit; }

  // Save order + decrement stock in transaction
  $pdo->beginTransaction();
  try {
    $stmt = $pdo->prepare("
      INSERT INTO orders (full_name, email, phone, address_line, city, country, notes, total, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PAID (DEMO)')
    ");
    $stmt->execute([$full_name, $email, $phone, $address, $city, $country, $notes, $total]);
    $orderId = (int)$pdo->lastInsertId();

    $stmtItem = $pdo->prepare("
      INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
      VALUES (?, ?, ?, ?, ?, ?)
    ");
    foreach ($orderLines as $ol) {
      $stmtItem->execute([$orderId, $ol["product_id"], $ol["product_name"], $ol["unit_price"], $ol["quantity"], $ol["line_total"]]);
    }

    // Decrement stock per product
    $stmtStock = $pdo->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE id = ? AND stock_qty >= ?");
    foreach ($qtyById as $pid => $q) {
      $stmtStock->execute([$q, $pid, $q]);
      if ($stmtStock->rowCount() !== 1) {
        throw new Exception("Stock update failed");
      }
    }

    $pdo->commit();

    unset($_SESSION["cart"]);
    $_SESSION["last_order_id"] = $orderId;

    header("Location: index.php?page=thankyou");
    exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION["checkout_error"] = "Checkout failed. Stock may have changed — try again.";
    header("Location: index.php?page=cart");
    exit;
  }
}

// Pages
$page = $_GET["page"] ?? "home";
$allowed = ["home", "products", "product", "cart", "checkout", "thankyou"];
if (!in_array($page, $allowed, true)) $page = "home";

require __DIR__ . "/../views/layout/header.php";
require __DIR__ . "/../views/{$page}.php";
require __DIR__ . "/../views/layout/footer.php";