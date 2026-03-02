<?php
session_start();
require __DIR__ . "/../app/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"] ?? "");
  $password = trim($_POST["password"] ?? "");

  $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND password = MD5(?)");
  $stmt->execute([$username, $password]);
  $admin = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($admin) {
    $_SESSION["admin_id"] = $admin["id"];
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid login details.";
  }
}
?>

<h2>Admin Login</h2>

<?php if ($error): ?>
  <p style="color:red;"><?= $error ?></p>
<?php endif; ?>

<form method="post">
  <input type="text" name="username" placeholder="Username" required><br><br>
  <input type="password" name="password" placeholder="Password" required><br><br>
  <button type="submit">Login</button>
</form>