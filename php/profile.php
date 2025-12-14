<?php
header("Content-Type: application/json");

require_once __DIR__ . "/../vendor/autoload.php";

// Redis
$redis = new Redis();
$redis->connect("127.0.0.1", 6379);

// Get POST data
$action = $_POST['action'] ?? '';
$token  = $_POST['token'] ?? '';
$email  = $_POST['email'] ?? '';

if ($action === '' || $token === '' || $email === '') {
  echo json_encode(["status" => "error", "message" => "Invalid request"]);
  exit;
}

// Validate session
$sessionEmail = $redis->get("session_$token");

if ($sessionEmail !== $email) {
  echo json_encode(["status" => "error", "message" => "Unauthorized"]);
  exit;
}

// MongoDB connection
$client = new MongoDB\Client("mongodb://127.0.0.1:27017");
$collection = $client->guvi_profiles->profiles;

// FETCH PROFILE
if ($action === "fetch") {

  $profile = $collection->findOne(["email" => $email]);

  if ($profile) {
    echo json_encode([
      "status" => "success",
      "data" => [
        "age" => $profile["age"] ?? "",
        "dob" => $profile["dob"] ?? "",
        "contact" => $profile["contact"] ?? ""
      ]
    ]);
  } else {
    echo json_encode(["status" => "success", "data" => null]);
  }
  exit;
}

// SAVE / UPDATE PROFILE
if ($action === "save") {

  $age = $_POST['age'] ?? '';
  $dob = $_POST['dob'] ?? '';
  $contact = $_POST['contact'] ?? '';

  $collection->updateOne(
    ["email" => $email],
    [
      '$set' => [
        "email" => $email,
        "age" => $age,
        "dob" => $dob,
        "contact" => $contact
      ]
    ],
    ["upsert" => true]
  );

  echo json_encode(["status" => "success"]);
  exit;
}
