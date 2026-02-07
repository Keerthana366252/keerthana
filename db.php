<?php
$servername = "localhost";
$username = "root";  // your DB username
$password = "";      // your DB password
$dbname = "aromi_ai"; // your DB name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
