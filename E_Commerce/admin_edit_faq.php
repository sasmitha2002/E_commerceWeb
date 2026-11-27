<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: coffeelogin.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) die("DB Error");

$id = $_GET['id'];
$faq = $conn->query("SELECT * FROM faqs WHERE id='$id'")->fetch_assoc();

/* UPDATE FAQ */
if (isset($_POST['update_faq'])) {
    $question = $_POST['question'];
    $answer   = $_POST['answer'];

    $conn->query("
        UPDATE faqs 
        SET question='$question', answer='$answer'
        WHERE id='$id'
    ");

    header("Location: admin_faqs.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit FAQ</title>

<style>
body { font-family: Arial; background:#fdf3e6; }
.box {
    width: 500px;
    margin: 60px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
}
textarea { width: 100%; height: 100px; }
input, textarea, button {
    padding: 8px;
    margin-top: 10px;
}
button {
    background: #6f4e37;
    color: #fff;
    border: none;
}
</style>

</head>
<body>

<div class="box">
<h2>Edit FAQ</h2>

<form method="POST">
  <label>Question</label>
  <input type="text" name="question"
         value="<?= htmlspecialchars($faq['question']) ?>" required>

  <label>Answer</label>
  <textarea name="answer" required><?= htmlspecialchars($faq['answer']) ?></textarea>

  <button type="submit" name="update_faq">Update FAQ</button>
</form>

<br>
<a href="admin_faqs.php">⬅ Back</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
