<?php
// Fetch products
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build category list
$cats = [];
foreach ($products as $p) {
  $c = trim((string)($p["category"] ?? ""));
  if ($c !== "") $cats[$c] = true;
}
$categories = array_keys($cats);
sort($categories);

$active = $_GET["cat"] ?? "All";
if ($active !== "All" && !in_array($active, $categories, true)) {
  $active = "All";
}

// Filter in PHP
$filtered = [];
foreach ($products as $p) {
  $c = trim((string)($p["category"] ?? ""));
  if ($active === "All" || $c === $active) $filtered[] = $p;
}
?>

<section class="phead">
  <div class="phead-left">
    <h1 class="phead-title">Shop</h1>
    <p class="phead-sub">Curated essentials. Clean cuts. Premium feel.</p>
  </div>

  <div class="phead-right">
    <div class="chip-row">
      <a class="chip <?= $active === "All" ? "is-active" : "" ?>" href="index.php?page=products">All</a>
      <?php foreach ($categories as $cat): ?>
        <a class="chip <?= $active === $cat ? "is-active" : "" ?>"
           href="index.php?page=products&cat=<?= urlencode($cat) ?>">
           <?= htmlspecialchars($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="pgrid">
  <?php foreach ($filtered as $p): ?>
    <?php $img = !empty($p["image"]) ? $p["image"] : "placeholder.jpg"; ?>
    <article class="pcard reveal">
      <a class="pcard-link" href="index.php?page=product&slug=<?= urlencode($p["slug"]) ?>">
        <div class="pimg"
             style="background-image:url('assets/images/<?= htmlspecialchars($img) ?>')">
          <div class="pimg-overlay"></div>
          <div class="pbadge">New</div>
          <div class="glare"></div>
        </div>

        <div class="pmeta">
          <div class="pname"><?= htmlspecialchars($p["name"]) ?></div>
          <div class="pcat"><?= htmlspecialchars($p["category"] ?? "Collection") ?></div>
        </div>

        <div class="pfoot">
          <div class="pprice">R<?= number_format((float)$p["price"], 2) ?></div>
          <span class="plink">View →</span>
        </div>
      </a>

      <div class="pquick">
        <a class="btn pbtn" href="index.php?page=product&slug=<?= urlencode($p["slug"]) ?>">Choose size</a>
      </div>
    </article>
  <?php endforeach; ?>
</section>