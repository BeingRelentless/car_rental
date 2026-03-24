<?php

$conn = new mysqli("localhost", "root", "password", "car_rental");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if all fields exist
if (!isset($_POST['name'], $_POST['email'], $_POST['password'], $_POST['role'])) {
    die("All fields are required");
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$role = $_POST['role'];

// Validate empty
if ($name === "" || $email === "" || $password === "") {
    die("Fields cannot be empty");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format");
}

// Validate role
if ($role !== "customer" && $role !== "agency") {
    die("Invalid role");
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Use prepared statement (prevents SQL injection)
$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);

if ($stmt->execute()) {
    echo "User registered successfully";
} else {
    echo "Error: " . $stmt->error;
}

?>