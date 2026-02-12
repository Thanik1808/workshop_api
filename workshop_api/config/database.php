<?php
$host = "localhost";
$username = "it67040233128";
$password = "O0S0U2Y9";
$db = "it67040233128";

$conn = new mysqli($host, $username, $password, $db);
if ($conn->connect_error) {
die(json_encode([
"status" => 500,
"message" => "Database connection failed"
]));
}
?>