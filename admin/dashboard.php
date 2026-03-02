<?php
require __DIR__ . "/_guard.php";
require __DIR__ . "/../app/db.php";

$flash = $_SESSION["flash"] ?? "";
$flash_type = $_SESSION["flash_type"] ?? "";
unset($_SESSION["flash"], $_SESSION["flash_type"]);

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <?php require __DIR__ . "/_style.php"; ?>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <div class="brand">ADMIN • Ecommerce-site</div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn" href="add-product.php">+ Add Product</a>
        <a class="btn ghost" href="../public/index.php" target="_blank">View Store</a>
        <a class="btn danger" href="logout.php">Logout</a>
      </div>
    </div>

    <?php if ($flash): ?>
      <div class="flash <?= $flash_type === "ok" ? "ok" : "err" ?>"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="card">
      <h2 style="margin:0 0 12px;">Products <span class="muted">(<?= count($products) ?>)</span></h2>

      <table>
        <thead>
          <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Slug</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <?php
                $img = $p["image"] ? "../public/assets/images/" . $p["image"] : "";
              ?>
              <div class="thumb" style="<?= $img ? "background-image:url('".htmlspecialchars($img)."')" : "" ?>"></div>
            </td>
            <td><strong><?= htmlspecialchars($p["name"]) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($p["category"] ?? "") ?></td>
            <td><strong>R<?= number_format((float)$p["price"], 2) ?></strong></td>
            <td class="muted"><?= htmlspecialchars($p["slug"]) ?></td>
            <td>
              <div class="row-actions">
                <a class="btn" href="edit-product.php?id=<?= (int)$p["id"] ?>">Edit</a>
                <form method="post" action="delete-product.php" onsubmit="return confirm('Delete this product?');" style="display:inline;">
                  <input type="hidden" name="id" value="<?= (int)$p["id"] ?>">
                  <button class="btn danger" type="submit">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (!count($products)): ?>
          <tr><td colspan="6" class="muted">No products yet. Click “Add Product”.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>