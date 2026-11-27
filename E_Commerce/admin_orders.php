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

/* UPDATE ORDER STATUS */
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status   = $_POST['status'];

    $conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");
    header("Location: admin_orders.php");
    exit();
}

/* DELETE ORDER */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM orders WHERE id='$id'");
    header("Location: admin_orders.php");
    exit();
}

/* FETCH ORDERS WITH USER DETAILS */
$sql = "
SELECT o.*, u.full_name, u.email
FROM orders o
JOIN users u ON o.user_id = u.id
ORDER BY o.order_date DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Manage Orders</title>

<style>
body {
    font-family: Arial;
    background: #fdf3e6;
}
.container {
    width: 90%;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
th {
    background: #f4f4f4;
}
select, button {
    padding: 6px;
}
button {
    background: #6f4e37;
    color: #fff;
    border: none;
    cursor: pointer;
}
.delete {
    color: red;
    text-decoration: none;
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
  <h2>Admin – Order Management</h2>
  <a href="admin_dashboard.php">⬅ Back</a>
</div>

<table>
<tr>
  <th>Order ID</th>
  <th>User</th>
  <th>Email</th>
  <th>Items</th>
  <th>Total (LKR)</th>
  <th>Date</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td>#<?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['full_name']) ?></td>
  <td><?= htmlspecialchars($row['email']) ?></td>
  <td><?= htmlspecialchars($row['order_items']) ?></td>
  <td><?= number_format($row['total_price'],2) ?></td>
  <td><?= $row['order_date'] ?></td>

  <td>
    <form method="POST" style="display:inline;">
      <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
      <select name="status">
        <option <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
        <option <?= $row['status']=='Delivered'?'selected':'' ?>>Delivered</option>
        <option <?= $row['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
      </select>
      <button type="submit" name="update_status">Update</button>
    </form>
  </td>

  <td>
    <a class="delete"
       href="?delete=<?= $row['id'] ?>"
       onclick="return confirm('Delete this order?')">
       Delete
    </a>
  </td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>

<?php $conn->close(); ?>
