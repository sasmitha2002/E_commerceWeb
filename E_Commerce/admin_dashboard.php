<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: coffeelogin.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body { font-family: Arial; background:#f4f4f4; }
    .box {
      width: 500px;
      margin: 60px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      text-align: center;
    }
    a {
      display: block;
      margin: 10px 0;
      text-decoration: none;
      background: #6f4e37;
      color: #fff;
      padding: 10px;
      border-radius: 5px;
    }
  </style>
</head>
<body>

<div class="box">
  <h2>Admin Dashboard</h2>
  <p>Welcome Admin, <b><?= htmlspecialchars($_SESSION['user_name']) ?></b></p>

  <a href="admin_products.php">Manage Products</a>
  <a href="admin_orders.php">Manage Orders</a>
  <a href="admin_users.php">Manage Users</a>
  <a href="admin_faqs.php">Manage FAQs</a>
  <a href="logout.php">Logout</a>
</div>

</body>
</html>
