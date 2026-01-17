<?php
require_once "db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Vui lòng nhập đủ Email và Password.";
    } else {
        // hash mật khẩu
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
            $stmt->execute([
                ":email" => $email,
                ":password" => $hash
            ]);
            $success = "Đăng ký thành công! Qua trang đăng nhập.";
        } catch (PDOException $e) {
            // trùng email
            if ($e->getCode() == 23000) $error = "Email đã tồn tại!";
            else $error = "Lỗi: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Register</title>
</head>
<body>
<h2>Đăng ký</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<form method="post">
  <div>
    <label>Email:</label>
    <input type="email" name="email" required>
  </div>
  <div>
    <label>Password:</label>
    <input type="password" name="password" required>
  </div>
  <button type="submit">Đăng ký</button>
</form>

<p><a href="login.php">Qua trang đăng nhập</a></p>
</body>
</html>
