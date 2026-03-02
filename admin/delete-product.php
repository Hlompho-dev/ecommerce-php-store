<?php
require __DIR__ . "/_guard.php";
require __DIR__ . "/../app/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: dashboard.php");
  exit;
}

$id = (int)($_POST["id"] ?? 0);
if ($id <= 0) {
  header("Location: dashboard.php");
  exit;
}

// get image filename first
$stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

if ($row && !empty($row["image"])) {
  $path = __DIR__ . "/../public/assets/images/" . $row["image"];
  if (is_file($path)) @unlink($path);
}

$_SESSION["flash"] = "Product deleted.";
$_SESSION["flash_type"] = "ok";
header("Location: dashboard.php");
exit;