<?php
session_start();

// Optional: block guests
if (!isset($_SESSION['user_id'])) {
    header("Location: coffeelogin.html");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Coffee Menu</title>
  <link rel="stylesheet" href="c.css">

  <style>
    body { background:#fdf3e6; font-family: Arial; }
    header {
      background:#f8efe2;
      padding:20px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    header a { margin-left:15px; text-decoration:none; color:#000; }

    .products { padding:40px; }
    .product-grid {
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap:25px;
    }
    .product-card {
      background:#fff;
      padding:15px;
      border-radius:10px;
      text-align:center;
      box-shadow:0 0 8px rgba(0,0,0,0.1);
    }
    .product-card img {
      width:100%;
      height:200px;
      object-fit:cover;
      border-radius:8px;
    }
    .product-card button {
      background:#6f4e37;
      color:#fff;
      border:none;
      padding:8px 15px;
      cursor:pointer;
      border-radius:5px;
    }
  </style>
</head>

<body>

<header>
  <h2>Coffee</h2>
  <nav>
    <a href="coffee.php">Home</a>
    <a href="addtocart.php">Cart</a>
    <a href="dashboard.php">Dashboard</a>
  </nav>
</header>

<section class="products">
  <h2>Coffee Menu</h2>

  <div class="product-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="product-card">
        <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p>LKR <?= number_format($row['price'], 2) ?></p>
        <button onclick="addToCart('<?= htmlspecialchars($row['name']) ?>', <?= $row['price'] ?>)">
          Buy Now
        </button>
      </div>
    <?php endwhile; ?>
  </div>

  <div style="text-align:center; margin-top:30px;">
    <a href="addtocart.php">Go to Cart</a>
  </div>
</section>

<script>
function addToCart(name, price) {
  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  const existingItem = cart.find(item => item.name === name);
  if (existingItem) {
    existingItem.qty += 1;
  } else {
    cart.push({ name, price, qty: 1 });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  alert(name + " added to cart ☕");
}
</script>

</body>
</html>

<?php $conn->close(); ?>
