<?php
session_start();

/* Admin only */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: coffeelogin.html");
    exit();
}

/* DB connection */
$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ADD PRODUCT */
if (isset($_POST['add_product'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    $imageName = time() . "_" . $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmpName, "images/" . $imageName);

    $conn->query("INSERT INTO products (name, price, image)
                  VALUES ('$name', '$price', '$imageName')");

    header("Location: admin_products.php");
    exit();
}

/* DELETE PRODUCT */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // delete image file
    $img = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
    if ($img && file_exists("images/" . $img['image'])) {
        unlink("images/" . $img['image']);
    }

    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: admin_products.php");
    exit();
}

/* FETCH PRODUCTS */
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Manage Products</title>

<style>
body { font-family: Arial; background:#fdf3e6; }
.container {
    width: 85%;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
}
h2 { text-align: center; }

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
th { background: #f4f4f4; }
img { width: 70px; }

a.action {
    margin: 0 6px;
    font-weight: bold;
    text-decoration: none;
}
.view { color: #007bff; }
.edit { color: #28a745; }
.delete { color: red; }

.add-box {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 2px solid #ddd;
}
input, button {
    padding: 8px;
    margin: 5px;
}
button {
    background: #6f4e37;
    color: #fff;
    border: none;
    cursor: pointer;
}
.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>

</head>
<body>

<div class="container">

<div class="top">
  <h2>Manage Products</h2>
  <a href="admin_dashboard.php">⬅ Back</a>
</div>

<!-- PRODUCT LIST -->
<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Price (LKR)</th>
  <th>Image</th>
  <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= number_format($row['price'],2) ?></td>
  <td>
    <img src="images/<?= htmlspecialchars($row['image']) ?>">
  </td>
  <td>
    <a class="action view" href="admin_view_product.php?id=<?= $row['id'] ?>">View</a>
    <a class="action edit" href="admin_edit_product.php?id=<?= $row['id'] ?>">Edit</a>
    <a class="action delete"
       href="?delete=<?= $row['id'] ?>"
       onclick="return confirm('Delete this product?')">
       Delete
    </a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<!-- ADD PRODUCT -->
<div class="add-box">
<h3>Add New Product</h3>

<form method="POST" enctype="multipart/form-data">
  <input type="text" name="name" placeholder="Product Name" required>
  <input type="number" name="price" step="0.01" placeholder="Price" required>
  <input type="file" name="image" required>
  <button type="submit" name="add_product">Add Product</button>
</form>
</div>

</div>

</body>
</html>

<?php $conn->close(); ?>
