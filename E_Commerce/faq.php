<?php
// Optional login check
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header("Location: coffeelogin.html");
//     exit();
// }

/* DB connection */
$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* Fetch active FAQs */
$result = $conn->query("SELECT * FROM faqs WHERE status='active'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FAQ - Coffee Shop</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #fdf3e6;
}

header {
    background: #f8efe2;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header .logo {
    font-size: 22px;
    font-weight: bold;
}

header a {
    text-decoration: none;
    color: #000;
    margin-left: 15px;
}

.container {
    width: 80%;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
}

h2 {
    text-align: center;
    margin-bottom: 25px;
}

.faq-item {
    margin-bottom: 20px;
}

.faq-item h4 {
    margin: 0;
    cursor: pointer;
    background: #eee;
    padding: 12px;
    border-radius: 5px;
}

.faq-item p {
    display: none;
    padding: 12px;
    background: #fafafa;
    border-left: 4px solid #6f4e37;
    margin-top: 5px;
}
</style>
</head>

<body>

<header>
    <div class="logo">Coffee</div>
    <nav>
        <a href="coffee.php">Home</a>
        <a href="coffeemenu.php">Menu</a>
        <a href="dashboard.php">Dashboard</a>
    </nav>
</header>

<div class="container">
<h2>Frequently Asked Questions ☕</h2>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="faq-item">
            <h4 onclick="toggle(this)">
                <?= htmlspecialchars($row['question']) ?>
            </h4>
            <p><?= nl2br(htmlspecialchars($row['answer'])) ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No FAQs available.</p>
<?php endif; ?>

</div>

<script>
function toggle(el) {
    const p = el.nextElementSibling;
    p.style.display = p.style.display === "block" ? "none" : "block";
}
</script>

</body>
</html>

<?php $conn->close(); ?>
