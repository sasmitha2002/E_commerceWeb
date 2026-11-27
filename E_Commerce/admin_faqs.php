<?php
session_start();

/* Admin only */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: coffeelogin.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ADD FAQ */
if (isset($_POST['add_faq'])) {
    $question = $_POST['question'];
    $answer   = $_POST['answer'];

    $conn->query("INSERT INTO faqs (question, answer) VALUES ('$question', '$answer')");
    header("Location: admin_faqs.php");
    exit();
}

/* DELETE FAQ */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM faqs WHERE id='$id'");
    header("Location: admin_faqs.php");
    exit();
}

/* TOGGLE STATUS */
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $conn->query("
        UPDATE faqs 
        SET status = IF(status='active','inactive','active')
        WHERE id='$id'
    ");
    header("Location: admin_faqs.php");
    exit();
}

$result = $conn->query("SELECT * FROM faqs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin - FAQ Management</title>

<style>
body { font-family: Arial; background:#fdf3e6; }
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
    margin-top: 20px;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    vertical-align: top;
}
th { background: #f4f4f4; }
textarea { width: 100%; height: 60px; }
input, textarea, button {
    padding: 8px;
    margin: 5px 0;
}
button {
    background: #6f4e37;
    color: #fff;
    border: none;
    cursor: pointer;
}
a {
    text-decoration: none;
    font-weight: bold;
    margin-right: 6px;
}
.edit { color: #28a745; }
.delete { color: red; }
.status { color: #007bff; }
.top {
    display: flex;
    justify-content: space-between;
}
</style>

</head>
<body>

<div class="container">

<div class="top">
  <h2>Admin – FAQ Management</h2>
  <a href="admin_dashboard.php">⬅ Back</a>
</div>

<!-- ADD FAQ -->
<h3>Add New FAQ</h3>
<form method="POST">
  <input type="text" name="question" placeholder="FAQ Question" required>
  <textarea name="answer" placeholder="FAQ Answer" required></textarea>
  <button type="submit" name="add_faq">Add FAQ</button>
</form>

<!-- FAQ LIST -->
<table>
<tr>
  <th>ID</th>
  <th>Question</th>
  <th>Answer</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['question']) ?></td>
  <td><?= nl2br(htmlspecialchars($row['answer'])) ?></td>
  <td><?= $row['status'] ?></td>
  <td>
    <a class="edit" href="admin_edit_faq.php?id=<?= $row['id'] ?>">Edit</a>
    <a class="status" href="?toggle=<?= $row['id'] ?>">
      <?= $row['status']=='active' ? 'Disable' : 'Enable' ?>
    </a>
    <a class="delete" href="?delete=<?= $row['id'] ?>"
       onclick="return confirm('Delete this FAQ?')">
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
