<?php

session_start();

$conn = new mysqli("localhost", "root", "password", "car_rental");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Auth check
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized: Please login");
}

if ($_SESSION['role'] !== 'agency') {
    die("Only agencies can add cars");
}

// Validate input
if (!isset($_POST['brand'], $_POST['model'], $_POST['vehicle_number'], $_POST['seating_capacity'], $_POST['rent_per_day'])) {
    die("All fields required");
}

$brand = trim($_POST['brand']);
$model = trim($_POST['model']);
$vehicle_number = trim($_POST['vehicle_number']);
$capacity = intval($_POST['seating_capacity']);
$rent = floatval($_POST['rent_per_day']);

if ($brand === "" || $model === "" || $vehicle_number === "" || $capacity <= 0 || $rent <= 0) {
    die("Invalid input");
}

$agency_id = $_SESSION['user_id'];

// Updated query with brand
$stmt = $conn->prepare("INSERT INTO cars (agency_id, brand, model, vehicle_number, seating_capacity, rent_per_day) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssid", $agency_id, $brand, $model, $vehicle_number, $capacity, $rent);

if ($stmt->execute()) {
    echo "Car added successfully";
} else {
    echo "Error: " . $stmt->error;
}

?>