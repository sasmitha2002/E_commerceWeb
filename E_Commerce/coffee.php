<?php
session_start();

/* Redirect guest to login */
if (!isset($_SESSION['user_id'])) {
    header("Location: coffeelogin.html");
    exit();
}

/* FIX: safely check role (this removes the warning) */
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link rel="stylesheet" href="coffee.css">
</head>

<body>

<header>
  <div class="auth-links">
    <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
    <a href="dashboard.php" class="btn small">Dashboard</a>
    <a href="coffeemenu.php" class="btn small">Menu</a>
    <a href="faq.php" class="btn small">FAQ</a>
    <a href="addtocart.php" class="btn small">Add to Cart</a>
    <a href="logout.php" class="btn small">Logout</a>
  </div>
</header>

<nav class="navbar" id="navbar">
  <div class="logo">Coffee</div>
</nav>

<script>
const images = [
  "https://images.unsplash.com/photo-1509042239860-f550ce710b93",
  "https://images.unsplash.com/photo-1511920170033-f8396924c348",
  "https://images.unsplash.com/photo-1498804103079-a6351b050096"
];

let index = 0;
const navbar = document.getElementById("navbar");
navbar.style.backgroundImage = `url('${images[index]}')`;

setInterval(() => {
  index = (index + 1) % images.length;
  navbar.style.backgroundImage = `url('${images[index]}')`;
}, 2000);
</script>

<section class="hero">
  <div class="hero-text">
    <h1>Coffee lovers</h1>
    <p>Order your favorite coffee and snacks online, delivered to your doorstep.</p>
  </div>
</section>

<footer>
  <p>© 2025 Coffee. All Rights Reserved.</p>
</footer>

</body>
</html>
