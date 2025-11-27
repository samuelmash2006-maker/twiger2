<?php
// db.php
$servername = "localhost";
$username = "root";
$password = ""; // Set your DB password
$dbname = "twiger_inventory";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>