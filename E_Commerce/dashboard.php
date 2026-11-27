<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: coffeelogin.html");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT full_name, email, phone, address FROM users WHERE id='$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
  <link rel="stylesheet" href="coffee.css">
  <style>
    .dashboard {
      max-width: 600px;
      margin: 60px auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .dashboard h2 {
      margin-bottom: 15px;
    }
    .dashboard p {
      margin: 8px 0;
    }
    .dashboard a {
      display: inline-block;
      margin: 10px 5px 0 0;
    }
  </style>
</head>

<body>

<div class="dashboard">
  <h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?> 👋</h2>

  <p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
  <p><b>Phone:</b> <?php echo htmlspecialchars($user['phone']); ?></p>
  <p><b>Address:</b> <?php echo htmlspecialchars($user['address']); ?></p>

  <hr>

  <a href="coffeemenu.html" class="btn small">View Menu</a>
  <a href="addtocart.html" class="btn small">My Cart</a>
  <a href="coffee.php" class="btn small">Home</a>
  <a href="logout.php" class="btn small">Logout</a>
  <a href="edit_profile.php" class="btn small">Edit Profile</a>
  <a href="orders.php" class="btn small">Order History</a>


</div>

</body>
</html>

<?php $conn->close(); ?>
