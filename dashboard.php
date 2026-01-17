<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$email = $_SESSION["user"];
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body>
<h2>Dashboard</h2>
<p>Xin chào, <b><?= htmlspecialchars($email) ?></b></p>

<form action="logout.php" method="post">
  <button type="submit">Đăng xuất</button>
</form>
</body>
</html>
