<?php
header("Content-Type: application/json");

// MySQL connection
$conn = new mysqli("127.0.0.1", "root", "", "guvi_db", 3307);

if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "Database connection failed"]);
  exit;
}

// Get POST data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  echo json_encode(["status" => "error", "message" => "All fields are required"]);
  exit;
}

// Prepared statement
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
  echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
  exit;
}

$stmt->bind_result($hashedPassword);
$stmt->fetch();

// Verify password
if (!password_verify($password, $hashedPassword)) {
  echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
  exit;
}

// Redis connection
$redis = new Redis();
$redis->connect("127.0.0.1", 6379);

// Generate token
$token = bin2hex(random_bytes(16));

// Store session in Redis (1 hour)
$redis->setex("session_$token", 3600, $email);

// Success
echo json_encode([
  "status" => "success",
  "token" => $token,
  "email" => $email
]);
