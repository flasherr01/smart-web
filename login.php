<?php
session_start();
$conn = new mysqli("localhost","root","","smartarea");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $u = $_POST['username'];
  $p = $_POST['password'];

  $q = $conn->query("SELECT * FROM admins 
                     WHERE username='$u' AND password='$p'");

  if ($q->num_rows > 0) {
    $_SESSION['admin'] = $u;
    header("Location: location.php");
    exit;
  }

  $error = "Login gagal";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">

<form method="POST" class="bg-white p-4 rounded shadow" style="width:300px">
<h4 class="text-center mb-3">Admin Login</h4>

<input name="username" class="form-control mb-2" placeholder="Username" required>
<input name="password" type="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-dark w-100">Login</button>
<?php if(isset($error)) echo "<small class='text-danger'>$error</small>"; ?>
</form>

</body>
</html>
