<?php
$conn = new mysqli("localhost", "root", "", "coffee_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$full_name = $_POST['full_name'];
$email     = $_POST['email'];
$phone     = $_POST['phone'];
$password  = $_POST['password'];
$address   = $_POST['address'];

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert data
$sql = "INSERT INTO users (full_name, email, phone, password, address)
        VALUES ('$full_name', '$email', '$phone', '$hashed_password', '$address')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Signup Successful'); window.location='coffee.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
