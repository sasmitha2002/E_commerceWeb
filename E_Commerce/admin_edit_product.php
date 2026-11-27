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

/* UPDATE PRODUCT */
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $imageName);
        $conn->query("UPDATE products SET name='$name', price='$price', image='$imageName' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price' WHERE id=$id");
    }

    header("Location: admin_products.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<style>
body { font-family: Arial; background:#fdf3e6; }
.box {
    width: 400px;
    margin: 60px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
}
input { width: 100%; padding: 8px; margin: 10px 0; }
button {
    background: #6f4e37;
    color: #fff;
    padding: 10px;
    border: none;
    cursor: pointer;
}
</style>
</head>
<body>

<div class="box">
<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">
  <label>Name</label>
  <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

  <label>Price</label>
  <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

  <label>Change Image (optional)</label>
  <input type="file" name="image">

  <button type="submit" name="update">Update Product</button>
</form>

<br>
<a href="admin_products.php">⬅ Back</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
