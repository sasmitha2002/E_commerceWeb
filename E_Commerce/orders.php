<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: coffeelogin.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database error");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY order_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Order History</title>
  <style>
    body { font-family: Arial; background:#fdf3e6; }
    .box {
      width: 80%;
      margin: 50px auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th { background: #f4f4f4; }
  </style>
</head>
<body>

<div class="box">
  <h2>My Order History</h2>

  <?php if ($result->num_rows > 0): ?>
  <table>
    <tr>
      <th>Order ID</th>
      <th>Items</th>
      <th>Total (LKR)</th>
      <th>Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td>#<?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['order_items']) ?></td>
      <td><?= number_format($row['total_price'], 2) ?></td>
      <td><?= $row['order_date'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
    <p>No orders found ☕</p>
  <?php endif; ?>

  <br>
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
