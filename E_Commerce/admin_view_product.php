<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: coffeelogin.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>View Product</title>
<style>
body { font-family: Arial; background:#fdf3e6; }
.box {
    width: 400px;
    margin: 60px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
}
img { width: 200px; margin-bottom: 15px; }
</style>
</head>
<body>

<div class="box">
<h2><?= htmlspecialchars($product['name']) ?></h2>
<img src="images/<?= htmlspecialchars($product['image']) ?>">
<p><b>Price:</b> LKR <?= number_format($product['price'],2) ?></p>

<a href="admin_products.php">⬅ Back</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
