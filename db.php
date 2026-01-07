<?php
$host = "localhost";
$user = "root";   // default XAMPP/MAMP user
$pass = "";       // default password is empty
$db   = "herald_db";  // your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
