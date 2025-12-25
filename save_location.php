<?php
date_default_timezone_set("Asia/Jakarta"); // ✅ WAJIB

$conn = new mysqli("localhost", "root", "", "smartarea");
if ($conn->connect_error) {
  http_response_code(500);
  exit("DB Error");
}

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $conn->prepare("
  INSERT INTO user_locations (latitude, longitude, device, browser)
  VALUES (?, ?, ?, ?)
");

$stmt->bind_param(
  "ddss",
  $data['latitude'],
  $data['longitude'],
  $data['device'],
  $data['browser']
);

$stmt->execute();
$stmt->close();
$conn->close();

echo json_encode(["status" => "ok"]);
