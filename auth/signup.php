<?php
require '../config/config.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

$connect->query("INSERT INTO users (username,password) VALUES ('$username','$password')");

echo json_encode(["message"=>"user created"]);
?>