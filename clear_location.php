<?php
session_start();
if (!isset($_SESSION["admin"])) exit;

$conn = new mysqli("localhost","root","","smartarea");
$conn->query("TRUNCATE user_locations");
header("Location: location.php");
