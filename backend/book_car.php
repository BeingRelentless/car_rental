<?php

session_start();

$conn = new mysqli("localhost", "root", "password", "car_rental");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔐 Check login
if (!isset($_SESSION['user_id'])) {
    die("Unauthorized: Please login");
}

// 🔐 Only customers can book
if ($_SESSION['role'] !== 'customer') {
    die("Only customers can book cars");
}

// Validate input
if (!isset($_POST['car_id'], $_POST['start_date'], $_POST['days'])) {
    die("All fields required");
}

$car_id = intval($_POST['car_id']);
$start_date = $_POST['start_date'];
$days = intval($_POST['days']);

if ($car_id <= 0 || $days <= 0) {
    die("Invalid input");
}

// 🔍 Get car rent
$stmt = $conn->prepare("SELECT rent_per_day FROM cars WHERE id = ?");
$stmt->bind_param("i", $car_id);
$stmt->execute();

$result = $stmt->get_result();
$car = $result->fetch_assoc();

if (!$car) {
    die("Car not found");
}

$rent_per_day = $car['rent_per_day'];
$total_price = $rent_per_day * $days;

$customer_id = $_SESSION['user_id'];

// 💾 Insert booking
$stmt = $conn->prepare("INSERT INTO bookings (car_id, customer_id, start_date, days, total_price) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisid", $car_id, $customer_id, $start_date, $days, $total_price);

if ($stmt->execute()) {
    echo "Car booked successfully. Total price: " . $total_price;
} else {
    echo "Error: " . $stmt->error;
}

?>