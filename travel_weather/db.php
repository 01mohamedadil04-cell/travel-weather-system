<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "travel_weather";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set UTF-8 encoding
$conn->set_charset("utf8");

?>