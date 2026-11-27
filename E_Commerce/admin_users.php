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

/* UPDATE USER ROLE */
if (isset($_POST['update_role'])) {
    $user_id = $_POST['user_id'];
    $role    = $_POST['role'];

    // prevent admin changing own role
    if ($user_id != $_SESSION['user_id']) {
        $conn->query("UPDATE users SET role='$role' WHERE id='$user_id'");
    }

    header("Location: admin_users.php");
    exit();
}

/* DELETE USER */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // prevent deleting own admin account
    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id='$id'");
    }

    header("Location: admin_users.php");
    exit();
}

/* FETCH USERS */
$result = $conn->query("SELECT id, full_name, email, phone, role FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Manage Users</title>

<style>
body {
    font-family: Arial;
    background: #fdf3e6;
}
.container {
    width: 85%;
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
.note {
    color: #777;
    font-size: 14px;
}
</style>

</head>
<body>

<div class="container">

<div class="top">
  <h2>Admin – User Management</h2>
  <a href="admin_dashboard.php">⬅ Back</a>
</div>

<p class="note">* Admin cannot delete or change their own role</p>

<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Role</th>
  <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['full_name']) ?></td>
  <td><?= htmlspecialchars($row['email']) ?></td>
  <td><?= htmlspecialchars($row['phone']) ?></td>

  <td>
    <?php if ($row['id'] == $_SESSION['user_id']): ?>
      <b><?= $row['role'] ?></b>
    <?php else: ?>
      <form method="POST" style="display:inline;">
        <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
        <select name="role">
          <option <?= $row['role']=='user'?'selected':'' ?>>user</option>
          <option <?= $row['role']=='admin'?'selected':'' ?>>admin</option>
        </select>
        <button type="submit" name="update_role">Update</button>
      </form>
    <?php endif; ?>
  </td>

  <td>
    <?php if ($row['id'] != $_SESSION['user_id']): ?>
      <a class="delete"
         href="?delete=<?= $row['id'] ?>"
         onclick="return confirm('Delete this user?')">
         Delete
      </a>
    <?php else: ?>
      —
    <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>

<?php $conn->close(); ?>
