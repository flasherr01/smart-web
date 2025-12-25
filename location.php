<?php
session_start();
if (!isset($_SESSION["admin"])) {
  header("Location: login.php");
  exit;
}

$conn = new mysqli("localhost","root","","smartarea");
date_default_timezone_set("Asia/Jakarta");

$q = $conn->query("SELECT * FROM user_locations ORDER BY id DESC");
$data = [];
while ($r = $q->fetch_assoc()) {
  $data[] = $r;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SmartArea - Location</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- LEAFLET -->
<link rel="stylesheet"
 href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">SmartArea Admin</span>
  <div>
    <a href="clear_location.php"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Hapus semua data?')">Hapus Semua</a>
    <a href="logout.php" class="btn btn-secondary btn-sm">Logout</a>
  </div>
</nav>

<div class="container my-4">

<!-- MAP -->
<div id="map" style="height:450px" class="mb-4 rounded shadow"></div>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-dark">
<tr>
  <th>#</th>
  <th>Waktu</th>
  <th>Device</th>
  <th>Browser</th>
</tr>
</thead>
<tbody>
<?php foreach($data as $i=>$d): ?>
<tr>
  <td><?= $i+1 ?></td>
  <td><?= date("d/m/Y H:i:s", strtotime($d["timestamp"])) ?> WIB</td>
  <td><?= htmlspecialchars($d["device"]) ?></td>
  <td><?= htmlspecialchars($d["browser"]) ?></td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>

</div>

<script>
const locations = <?= json_encode($data) ?>;
</script>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const map = L.map('map').setView([-2.5,118],5);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
  attribution:'© OpenStreetMap'
}).addTo(map);

locations.forEach(l => {
  if(!l.latitude || !l.longitude) return;
  L.marker([l.latitude,l.longitude]).addTo(map)
    .bindPopup(`
      <b>Waktu:</b> ${l.timestamp}<br>
      <b>Device:</b> ${l.device}<br>
      <b>Browser:</b> ${l.browser}
    `);
});
</script>

</body>
</html>
