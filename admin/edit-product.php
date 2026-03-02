<?php
require __DIR__ . "/_guard.php";
require __DIR__ . "/../app/db.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { header("Location: dashboard.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) { header("Location: dashboard.php"); exit; }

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
    $imageName = $product["image"];

    // Optional: replace image
    if (!empty($_FILES["image"]["name"])) {
      $tmp = $_FILES["image"]["tmp_name"];
      $err = $_FILES["image"]["error"];

      if ($err === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg","jpeg","png","webp"];
        if (!in_array($ext, $allowed, true)) {
          $error = "Image must be JPG, PNG, or WEBP.";
        } else {
          $newName = "p_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
          $destDir = __DIR__ . "/../public/assets/images";
          if (!is_dir($destDir)) mkdir($destDir, 0777, true);
          $dest = $destDir . "/" . $newName;

          if (move_uploaded_file($tmp, $dest)) {
            // delete old image
            if ($imageName) {
              $oldPath = $destDir . "/" . $imageName;
              if (is_file($oldPath)) @unlink($oldPath);
            }
            $imageName = $newName;
          } else {
            $error = "Failed to upload image.";
          }
        }
      } else {
        $error = "Image upload error.";
      }
    }

    if ($error === "") {
      $stmt = $pdo->prepare("
        UPDATE products
        SET name = ?, price = ?, category = ?, description = ?, image = ?, stock_qty = ?, sizes = ?
        WHERE id = ?
      ");
      $stmt->execute([$name, $price, $category, $description, $imageName, $stock_qty, $sizes, $id]);

      $_SESSION["flash"] = "Product updated successfully.";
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
  <title>Edit Product</title>
  <?php require __DIR__ . "/_style.php"; ?>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">Edit Product</div>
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
            <input name="name" required value="<?= htmlspecialchars($_POST["name"] ?? $product["name"]) ?>">
          </div>
          <div>
            <label>Price (R) *</label>
            <input name="price" type="number" step="0.01" min="0" required value="<?= htmlspecialchars($_POST["price"] ?? $product["price"]) ?>">
          </div>
        </div>

        <div class="grid">
          <div>
            <label>Stock Qty *</label>
            <input name="stock_qty" type="number" min="0" required value="<?= htmlspecialchars($_POST["stock_qty"] ?? ($product["stock_qty"] ?? 0)) ?>">
          </div>
          <div>
            <label>Sizes (comma-separated)</label>
            <input name="sizes" value="<?= htmlspecialchars($_POST["sizes"] ?? ($product["sizes"] ?? "S,M,L,XL")) ?>">
          </div>
        </div>

        <div class="grid">
          <div>
            <label>Category</label>
            <input name="category" value="<?= htmlspecialchars($_POST["category"] ?? ($product["category"] ?? "")) ?>">
          </div>
          <div>
            <label>Replace Image (optional)</label>
            <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
          </div>
        </div>

        <?php if (!empty($product["image"])): ?>
          <div style="margin:10px 0;">
            <div class="muted" style="font-weight:800; margin-bottom:8px;">Current image:</div>
            <div class="thumb" style="width:120px;height:120px;background-image:url('<?= htmlspecialchars("../public/assets/images/".$product["image"]) ?>')"></div>
          </div>
        <?php endif; ?>

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($_POST["description"] ?? ($product["description"] ?? "")) ?></textarea>

        <div style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
          <button class="btn" type="submit">Save Changes</button>
          <a class="btn ghost" href="dashboard.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>