<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "smartarea");
if ($conn->connect_error) {
  echo json_encode([]);
  exit;
}

$result = $conn->query("
  SELECT 
    id,
    DATE_FORMAT(timestamp, '%d/%m/%Y %H:%i:%s') AS time,
    latitude AS lat,
    longitude AS lon,
    device,
    browser
  FROM user_locations
  ORDER BY id DESC
");

$data = [];
while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);

$conn->close();
