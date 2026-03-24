<?php

session_start(); // VERY IMPORTANT

$conn = new mysqli("localhost", "root", "password", "car_rental");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Validate input
if (!isset($_POST['email'], $_POST['password'])) {
    die("Email and password required");
}

$email = trim($_POST['email']);
$password = $_POST['password'];

// Get user
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check user + password
if ($user && password_verify($password, $user['password'])) {
    
    // Create session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    echo "Login successful";

} else {
    echo "Invalid credentials";
}

?>