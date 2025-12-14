<?php
header('Content-Type: application/json');

// MySQL connection
$host = "localhost";
$db = "guvi_db";
$user = "root";
$pass = ""; // Change if you have a password
$conn = new mysqli($host, $user, $pass, $db,3307);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

// Get POST data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Prepared statement to insert user
$stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registration successful"]);
} else {
    if ($conn->errno === 1062) {
        echo json_encode(["status" => "error", "message" => "Email already registered"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Registration failed"]);
    }
}

$stmt->close();
$conn->close();
?>
