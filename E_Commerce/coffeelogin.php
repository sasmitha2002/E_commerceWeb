<?php
session_start();

$conn = new mysqli("localhost", "root", "", "coffee_db");
if ($conn->connect_error) {
    die("Database connection failed");
}

$login    = $_POST['login'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$login' OR phone='$login'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: coffee.php");
        }
        exit();

    } else {
        echo "<script>alert('Incorrect password'); window.location='coffeelogin.html';</script>";
    }
} else {
    echo "<script>alert('User not found'); window.location='coffeelogin.html';</script>";
}

$conn->close();
?>
