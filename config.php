<?php
// config.php
$host = "localhost";
$user = "root";
$pass = ""; // replace with your MySQL password
$db   = "farm_market";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
