<?php
require __DIR__ . "/_guard.php";
require __DIR__ . "/../app/db.php";

function slugify($text) {
  $text = strtolower(trim($text));
  $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
  $text = trim($text, '-');
  return $text ?: "item";
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"] ?? "");
  $price = (float)($_POST["price"] ?? 0);
  $category = trim($_POST["category"] ?? "");
  $description = trim($_POST["description"] ?? "");
  $stock_qty = (int)($_POST["stock_qty"] ?? 0);
  $sizes = trim($_POST["sizes"] ?? "S,M,L,XL");

  if ($name === "" || $price <= 0) {
    $error = "Name and price are required (price must be > 0).";
  } elseif ($stock_qty < 0) {
    $error = "Stock cannot be negative.";
  } else {
    // Generate unique slug
    $base = slugify($name);
    $slug = $base;
    $i = 2;
    while (true) {
      $stmt = $pdo->prepare("SELECT id FROM products WHERE slug = ? LIMIT 1");
      $stmt->execute([$slug]);
      if (!$stmt->fetch()) break;
      $slug = $base . "-" . $i;
      $i++;
    }

    // Image upload
    $imageName = null;
    if (!empty($_FILES["image"]["name"])) {
      $tmp = $_FILES["image"]["tmp_name"];
      $err = $_FILES["image"]["error"];

      if ($err === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg","jpeg","png","webp"];

        if (!in_array($ext, $allowed, true)) {
          $error = "Image must be JPG, PNG, or WEBP.";
        } else {
          $imageName = "p_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
          $destDir = __DIR__ . "/../public/assets/images";
          if (!is_dir($destDir)) mkdir($destDir, 0777, true);
          $dest = $destDir . "/" . $imageName;

          if (!move_uploaded_file($tmp, $dest)) {
            $error = "Failed to upload image.";
          }
        }
      } else {
        $error = "Image upload error.";
      }
    }

    if ($error === "") {
      $stmt = $pdo->prepare("
        INSERT INTO products (name, slug, price, category, description, image, stock_qty, sizes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
      ");
      $stmt->execute([$name, $slug, $price, $category, $description, $imageName, $stock_qty, $sizes]);

      $_SESSION["flash"] = "Product added successfully.";
      $_SESSION["flash_type"] = "ok";
      header("Location: dashboard.php");
      exit;
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Product</title>
  <?php require __DIR__ . "/_style.php"; ?>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">Add Product</div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn ghost" href="dashboard.php">← Back</a>
        <a class="btn danger" href="logout.php">Logout</a>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="flash err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
      <form method="post" enctype="multipart/form-data">
        <div class="grid">
          <div>
            <label>Product Name *</label>
            <input name="name" required value="<?= htmlspecialchars($_POST["name"] ?? "") ?>">
          </div>
          <div>
            <label>Price (R) *</label>
            <input name="price" type="number" step="0.01" min="0" required value="<?= htmlspecialchars($_POST["price"] ?? "") ?>">
          </div>
        </div>

        <div class="grid">
          <div>
            <label>Stock Qty *</label>
            <input name="stock_qty" type="number" min="0" required value="<?= htmlspecialchars($_POST["stock_qty"] ?? "0") ?>">
          </div>
          <div>
            <label>Sizes (comma-separated)</label>
            <input name="sizes" value="<?= htmlspecialchars($_POST["sizes"] ?? "S,M,L,XL") ?>" placeholder="S,M,L,XL">
          </div>
        </div>

        <div class="grid">
          <div>
            <label>Category</label>
            <input name="category" value="<?= htmlspecialchars($_POST["category"] ?? "") ?>" placeholder="e.g. Hoodies">
          </div>
          <div>
            <label>Image (JPG/PNG/WEBP)</label>
            <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
          </div>
        </div>

        <label>Description</label>
        <textarea name="description" placeholder="Describe the product..."><?= htmlspecialchars($_POST["description"] ?? "") ?></textarea>

        <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
          <button class="btn" type="submit">Save Product</button>
          <a class="btn ghost" href="dashboard.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>