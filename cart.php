<?php
session_start();

// list sản phẩm hardcode
$products = [
    1 => "Áo thun",
    2 => "Quần jean",
    3 => "Giày sneaker",
    4 => "Mũ lưỡi trai"
];

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = []; // mảng
}

// thêm vào giỏ theo GET
if (isset($_GET["add"])) {
    $id = (int)$_GET["add"];
    if (isset($products[$id])) {
        $_SESSION["cart"][] = $id; // lưu id
    }
    header("Location: cart.php");
    exit;
}

// xóa giỏ (cho tiện test)
if (isset($_GET["clear"])) {
    $_SESSION["cart"] = [];
    header("Location: cart.php");
    exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Cart</title>
</head>
<body>
<h2>Danh sách sản phẩm</h2>
<ul>
  <?php foreach ($products as $id => $name): ?>
    <li>
      <?= htmlspecialchars($name) ?> (ID: <?= $id ?>)
      <a href="cart.php?add=<?= $id ?>">Thêm vào giỏ</a>
    </li>
  <?php endforeach; ?>
</ul>

<h2>Giỏ hàng (ID đã chọn)</h2>
<?php if (empty($_SESSION["cart"])): ?>
  <p>Chưa có sản phẩm nào.</p>
<?php else: ?>
  <ul>
    <?php foreach ($_SESSION["cart"] as $id): ?>
      <li>ID: <?= $id ?> - <?= htmlspecialchars($products[$id] ?? "Không tồn tại") ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<p>
  <a href="cart.php?clear=1">Xóa giỏ</a>
</p>

<p>F5 lại trang, giỏ vẫn còn → đúng Session.</p>
</body>
</html>
