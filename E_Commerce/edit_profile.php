<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: coffeelogin.html");
    exit();
}

// DB connection
$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();

// Update profile
if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $address   = $_POST['address'];

    $conn->query("UPDATE users SET 
        full_name='$full_name',
        email='$email',
        phone='$phone',
        address='$address'
        WHERE id='$user_id'
    ");

    $_SESSION['user_name'] = $full_name;

    echo "<script>alert('Profile updated successfully'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile</title>

<style>
body {
    margin: 0;
    background: #fdf3e6;
    font-family: Arial, sans-serif;
}

/* HEADER */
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
    font-weight: 500;
}

/* FORM CARD */
.profile-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 60px;
}

.profile-card {
    width: 450px;
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

.profile-card h2 {
    text-align: center;
    margin-bottom: 25px;
}

/* FORM ELEMENTS */
.profile-card label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
}

.profile-card input,
.profile-card textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.profile-card textarea {
    resize: none;
}

/* BUTTONS */
.btn-group {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.update-btn {
    background: #6f4e37;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.back-btn {
    background: #3e2723;
    color: #fff;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 6px;
}
</style>
</head>

<body>

<header>
    <div class="logo">Coffee</div>
    <a href="dashboard.php">Dashboard</a>
</header>

<div class="profile-wrapper">
    <div class="profile-card">
        <h2>Edit Profile</h2>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name"
                   value="<?= htmlspecialchars($user['full_name']) ?>" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($user['email']) ?>" required>

            <label>Phone</label>
            <input type="text" name="phone"
                   value="<?= htmlspecialchars($user['phone']) ?>" required>

            <label>Address</label>
            <textarea name="address" rows="3" required><?= htmlspecialchars($user['address']) ?></textarea>

            <div class="btn-group">
                <button type="submit" name="update" class="update-btn">
                    Update Profile
                </button>
                <a href="dashboard.php" class="back-btn">Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

<?php $conn->close(); ?>
