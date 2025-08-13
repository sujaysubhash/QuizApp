<?php

$server = "localhost";
$user = "root";
$password = "";
$db = "aptitudedb";

$conn = new mysqli($server, $user, $password, $db);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
//echo "Connection Failed";
}

//echo "Connected successfully";

?>